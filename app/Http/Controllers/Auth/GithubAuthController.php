<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GitHubAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GitHubAuthController extends Controller
{
    protected GitHubAuthService $gitHubAuthService;

    public function __construct(GitHubAuthService $gitHubAuthService)
    {
        $this->gitHubAuthService = $gitHubAuthService;
    }

    public function redirect(): RedirectResponse
    {
        $url = 'https://github.com/login/oauth/authorize?'.http_build_query([
            'client_id' => config('services.github.client_id'),
            'redirect_uri' => config('services.github.redirect'),
            'scope' => 'user:email',
            'state' => bin2hex(random_bytes(16)),
        ]);

        return redirect()->to($url);
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $code = $request->get('code');

            if (! $code) {
                throw new \Exception('لم يتم استلام كود المصادقة');
            }

            // -----------------------------
            // 1) Get Access Token
            // -----------------------------
            $httpClient = Http::withHeaders(['Accept' => 'application/json']);

            if (app()->environment('local')) {
                $httpClient = $httpClient->withOptions(['verify' => false]);
            }

            /** @var \Illuminate\Http\Client\Response $response */
            $response = $httpClient->post('https://github.com/login/oauth/access_token', [
                'client_id' => config('services.github.client_id'),
                'client_secret' => config('services.github.client_secret'),
                'code' => $code,
                'redirect_uri' => config('services.github.redirect'),
            ]);

            $tokenData = $response->json();

            if (! isset($tokenData['access_token'])) {
                throw new \Exception('فشل في الحصول على access token: '.($tokenData['error'] ?? 'Unknown error'));
            }

            $accessToken = $tokenData['access_token'];

            // -----------------------------
            // 2) Get GitHub User Data
            // -----------------------------
            $userClient = Http::withToken($accessToken)
                ->withHeaders([
                    'User-Agent' => 'TaskVerse-App',
                    'Accept' => 'application/vnd.github.v3+json',
                ]);

            if (app()->environment('local')) {
                $userClient = $userClient->withOptions(['verify' => false]);
            }

            /** @var \Illuminate\Http\Client\Response $userResponse */
            $userResponse = $userClient->get('https://api.github.com/user');
            $githubUser = $userResponse->json();

            // -----------------------------
            // 3) Get Email (if private)
            // -----------------------------
            $email = $githubUser['email'] ?? null;

            if (! $email) {
                /** @var \Illuminate\Http\Client\Response $emailsResponse */
                $emailsResponse = $userClient->get('https://api.github.com/user/emails');

                $emails = $emailsResponse->json();
                $primary = collect($emails)->firstWhere('primary', true);
                $email = $primary['email'] ?? ($emails[0]['email'] ?? null);
            }

            if (! $email) {
                throw new \Exception('لا يمكن الوصول إلى البريد الإلكتروني');
            }

            $email = strtolower(trim($email));

            // -----------------------------
            // 4) Prepare user data
            // -----------------------------
            $userData = [
                'name' => $githubUser['name'] ?? $githubUser['login'],
                'email' => $email,
                'github_id' => (string) $githubUser['id'],
                'avatar' => $githubUser['avatar_url'] ?? null,
                'nickname' => $githubUser['login'] ?? null,
            ];

            // -----------------------------
            // 5) Handle login/register logic
            // -----------------------------
            $result = $this->gitHubAuthService->handleAuth($userData);

            if (! empty($result['needs_verification'])) {
                $request->session()->put('pending_verification_email', $email);

                return redirect()
                    ->route('verify.otp')
                    ->with('success', $result['message']);
            }

            $request->session()->regenerate();

            return redirect()
                ->route('dashboard.index')
                ->with('success', $result['message']);

        } catch (\Exception $e) {
            return redirect()
                ->route('login')
                ->with('error', 'فشل تسجيل الدخول عبر GitHub: '.$e->getMessage());
        }
    }
}

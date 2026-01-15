<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GoogleAuthService;
use GuzzleHttp\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    protected GoogleAuthService $googleAuthService;

    public function __construct(GoogleAuthService $googleAuthService)
    {
        $this->googleAuthService = $googleAuthService;
    }

    /**
     * Redirect user to Google OAuth
     */
    public function redirect(): RedirectResponse
    {
        /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
        $driver = Socialite::driver('google');
        if (app()->environment('local')) {
            $driver->setHttpClient(new Client(['verify' => false]));
        }

        return $driver->stateless()->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function callback(Request $request): RedirectResponse
    {
        try {

            /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
            
            $driver = Socialite::driver('google');
            if (app()->environment('local')) {
                $driver->setHttpClient(new Client(['verify' => false]));
            }
            $socialUser = $driver->stateless()->user();

            $email = $socialUser->getEmail();
            $userData = [
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Google User',
                'email' => $email ? strtolower(trim($email)) : null,
                'google_id' => (string) $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
            ];

            if (! $userData['email']) {
                throw new \Exception('Google did not provide an email.');
            }

            $result = $this->googleAuthService->handleAuth($userData);

            if (! empty($result['needs_verification'])) {
                $request->session()->put('pending_verification_email', $userData['email']);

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
                ->with('error', 'فشل تسجيل الدخول عبر Google: '.$e->getMessage());
        }
    }
}

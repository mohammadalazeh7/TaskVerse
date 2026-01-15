<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OtpController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->is_verified && $user->email_verified_at) {
                return redirect()->route('dashboard.index')->with('info', 'Your account is already verified.');
            }
            $email = $user->email;
        } else {
            $email = $request->session()->get('pending_verification_email') ?? $request->query('email');
        }

        if (! $email) {
            return redirect()->route('register.form')->with('error', 'Please register first.');
        }

        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
        ]);

        try {
            $result = $this->authService->verifyOtp([
                'email' => $request->email,
                'code' => $request->code,
            ]);

            if ($result['success']) {
                $request->session()->forget('pending_verification_email');
                return redirect()->route('dashboard.index')->with('success', $result['message']);
            }

            return back()->withInput($request->only('email'))->with('error', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput($request->only('email'));
        }
    }

    public function resend(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        $result = $this->authService->resendOtp(['email' => $request->email]);

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}

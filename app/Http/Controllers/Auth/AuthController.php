<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequests;
use App\Http\Requests\RegisterUserRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index')->with('error', 'You must log out to access the registration page.');
        }

        return view('auth.register');
    }

    public function register(RegisterUserRequest $request): RedirectResponse
    {
        try {
            $result = $this->authService->register($request->validated());

            $request->session()->put('pending_verification_email', $request->email);

            return redirect()->route('verify.otp')->with('success', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index')->with('error', 'You are already logged in.');
        }

        return view('auth.login');
    }

    public function login(LoginUserRequests $request): RedirectResponse
    {
        try {
            $result = $this->authService->login($request->validated());
            return redirect()->route('dashboard.index')->with('success', $result['message']);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput($request->only('email'));
        }
    }

    public function logout(): RedirectResponse
    {
        $result = $this->authService->logout();
        return redirect()->route('login.form')->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}

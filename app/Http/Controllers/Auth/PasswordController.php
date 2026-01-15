<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\PasswordResetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
	protected PasswordResetService $service;

	public function __construct(PasswordResetService $service)
	{
		$this->service = $service;
	}

	public function showLinkRequestForm()
	{
		return view('auth.forgot-password');
	}

	public function sendResetLinkEmail(Request $request)
	{
		$data = $request->only('email');
		$validator = Validator::make($data, ['email' => 'required|email']);
		if ($validator->fails()) {
			return redirect()->back()->withErrors($validator)->withInput();
		}

		try {
			$this->service->sendResetLink($data['email']);
			return redirect()->back()->with('success', 'Reset link sent. Check your email.');
		} catch (ValidationException $e) {
			return redirect()->back()->withErrors($e->errors());
		}
	}

	public function showResetForm(Request $request, $token)
	{
		return view('auth.reset-password', ['request' => $request]);
	}

	public function reset(Request $request)
	{
		$data = $request->only('email', 'token', 'password', 'password_confirmation');

		$validator = Validator::make($data, [
			'email' => 'required|email',
			'token' => 'required|string',
			'password' => 'required|string|min:8|confirmed',
		]);

		if ($validator->fails()) {
			return redirect()->back()->withErrors($validator)->withInput();
		}

		try {
			$this->service->resetPassword($data);
			return redirect()->route('login.form')->with('success', 'Password updated. You can now log in.');
		} catch (ValidationException $e) {
			return redirect()->back()->withErrors($e->errors());
		}
	}
}

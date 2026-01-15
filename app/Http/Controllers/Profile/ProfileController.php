<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    protected ProfileService $service;

    public function __construct(ProfileService $service)
    {
        $this->service = $service;
    }

    public function show()
    {
        $user = auth()->user();
        $activities = $this->service->recentActivity($user, 20);
        return view('profile.show', compact('activities'));
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $data = $request->only(['name', 'email', 'phone_number', 'bio']);

        $validator = Validator::make($data, [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone_number' => 'nullable|string|max:30',
            'bio' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $avatar = $request->file('avatar');
            $this->service->updateProfile(auth()->user(), $data, $avatar);
            return redirect()->route('profile.show')->with('success', 'Profile updated.');
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }
    }

    public function disable(Request $request)
    {
        $this->service->disableAccount(auth()->user());
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form')->with('success', 'Your account has been disabled.');
    }

    public function destroy(Request $request)
    {
        $this->service->deleteAccount(auth()->user());
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form')->with('success', 'Your account has been deleted.');
    }
}

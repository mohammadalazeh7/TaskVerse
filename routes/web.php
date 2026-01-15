<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\GithubAuthController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Task\TaskController;
use App\Http\Controllers\Group\GroupController;
use App\Http\Controllers\Chat\ChatController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Notification\NotificationController;
use Illuminate\Support\Facades\Route;

//////////////////////////////////////////////////////
// 1️⃣ AUTH ROUTES
//////////////////////////////////////////////////////

Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // OTP Verification
    Route::get('/verify-otp', [OtpController::class, 'showForm'])->name('verify.otp');
    Route::post('/verify-otp', [OtpController::class, 'verify'])->name('verify.otp.submit');
    Route::post('/resend-otp', [OtpController::class, 'resend'])->name('resend.otp');

    // OAuth
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('oauth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('oauth.google.callback');

    Route::get('/auth/github/redirect', [GithubAuthController::class, 'redirect'])->name('oauth.github.redirect');
    Route::get('/auth/github/callback', [GithubAuthController::class, 'callback'])->name('oauth.github.callback');
    
    // Password Reset
    Route::middleware('guest')->group(function () {
        Route::get('/forgot-password', [PasswordController::class, 'showLinkRequestForm'])
            ->name('password.request');
        Route::post('/forgot-password', [PasswordController::class, 'sendResetLinkEmail'])
            ->name('password.email');
        Route::get('/reset-password/{token}', [PasswordController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [PasswordController::class, 'reset'])
            ->name('password.update');
    });
});

// Logout
Route::middleware('auth')->get('/logout', [AuthController::class, 'logout'])->name('logout');

//////////////////////////////////////////////////////
// 2️⃣ DASHBOARD ROUTES
//////////////////////////////////////////////////////

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/my-tasks', [DashboardController::class, 'myTasks'])->name('dashboard.my-tasks');
    Route::get('/my-groups', [DashboardController::class, 'myGroups'])->name('dashboard.my-groups');
});

//////////////////////////////////////////////////////
// 3️⃣ TASKS ROUTES
//////////////////////////////////////////////////////

Route::middleware('auth')->prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/store', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});

//////////////////////////////////////////////////////
// 4️⃣ GROUPS ROUTES
//////////////////////////////////////////////////////

Route::middleware('auth')->prefix('groups')->group(function () {
    Route::get('/', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/store', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::get('/{group}/edit', [GroupController::class, 'edit'])->name('groups.edit');
    Route::put('/{group}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');

    // Group member actions
    Route::post('/{group}/invite', [GroupController::class, 'inviteMember'])->name('groups.invite');
    Route::post('/{group}/remove-member', [GroupController::class, 'removeMember'])->name('groups.remove-member');
});

//////////////////////////////////////////////////////
// 5️⃣ CHAT ROUTES
//////////////////////////////////////////////////////

Route::middleware('auth')->prefix('chat')->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/group/{group}', [ChatController::class, 'group'])->name('chat.group');
    Route::post('/group/{group}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
});

//////////////////////////////////////////////////////
// 6️⃣ PROFILE ROUTES
//////////////////////////////////////////////////////

Route::middleware('auth')->prefix('profile')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/disable', [ProfileController::class, 'disable'])->name('profile.disable');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//////////////////////////////////////////////////////
// 7️⃣ NOTIFICATIONS ROUTES
//////////////////////////////////////////////////////

Route::middleware('auth')->prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/mark-read', [NotificationController::class, 'markRead'])->name('notifications.mark-read');
});

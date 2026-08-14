<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\Auth\{
    AuthenticatedSessionController,
    RegisteredUserController,
    PasswordResetLinkController,
    NewPasswordController,
    ConfirmablePasswordController,
    EmailVerificationNotificationController,
    EmailVerificationPromptController,
    VerifyEmailController,
    PasswordController
};

//─────────────────────────────────────────────────────────────
// GUEST ROUTES (register, login, forgot/reset, change-pass, security-question)
//─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    // Register & Login
    Route::get('register', [RegisteredUserController::class, 'create'])
         ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
         ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Forgot-password & reset via email (Breeze)
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
         ->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
         ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
         ->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])
         ->name('password.store');

    // SIMPLE CHANGE-PASSWORD (guest only)
    Route::get('change-password', fn() => view('auth.change-password-guest'))
         ->name('password.change');
    Route::post('change-password', function (Request $req) {
        $req->validate([
            'email'             => 'required|email|exists:users,email',
            'current_password'  => 'required',
            'password'          => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $req->email)->first();
        if (! Hash::check($req->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($req->password)]);

        return redirect()
            ->route('login')
            ->with('status', 'Password berhasil diubah.');
    })->name('password.change.store');

    // RESET VIA SECURITY QUESTION
    // 1) Form input email
    Route::get('reset-security', fn() => view('auth.reset-security-email'))
         ->name('reset.security.email');

    // 2) Submit email → redirect to question
    Route::post('reset-security', function (Request $req) {
        $req->validate(['email' => 'required|email|exists:users,email']);
        $user = User::where('email', $req->email)->first();
        return redirect()->route('reset.security.question', $user);
    })->name('reset.security.email.send');

    // 3) Form question & new password
    Route::get('reset-security/{user}', function (User $user) {
        return view('auth.reset-security-question', compact('user'));
    })->name('reset.security.question');

    // 4) Process answer & reset
    Route::post('reset-security/{user}', function (Request $req, User $user) {
        $req->validate([
            'security_answer' => 'required|string',
            'password'        => 'required|min:8|confirmed',
        ]);

        if (! Hash::check($req->security_answer, $user->security_answer)) {
            return back()->withErrors(['security_answer' => 'Jawaban keamanan tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($req->password)]);

        return redirect()
            ->route('login')
            ->with('status', 'Password berhasil di-reset.');
    })->name('reset.security.question.post');
});

//─────────────────────────────────────────────────────────────
// AUTHENTICATED ROUTES (logout, email-verify, confirm-pass, update-pass)
//─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
         ->name('logout');

    // Email verification
    Route::get('verify-email', EmailVerificationPromptController::class)
         ->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
         ->middleware(['signed', 'throttle:6,1'])
         ->name('verification.verify');
    Route::post('email/verification-notification',
        [EmailVerificationNotificationController::class, 'store'])
         ->middleware('throttle:6,1')
         ->name('verification.send');

    // Confirm password (Breeze)
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
         ->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store'])
         ->name('password.confirm.store');

    // Update password after login
    Route::put('password', [PasswordController::class, 'update'])
         ->name('password.update');
});
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Http\Controllers\Auth\RegisterController;

Route::middleware('web')->group(function () {

    // CSRF token para Sanctum
    Route::get('/sanctum/csrf-cookie', function () {
        return response()->json(['csrf' => csrf_token()]);
    });

    // LOGIN
    Route::post('/login', function (Request $request) {
        $credentials = $request->only('email', 'password');
        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $request->session()->regenerate();

        return response()->json(['message' => 'Logged in']);
    });
    Route::get('/check-session', function () {
        return response()->json([
            'session_id' => session()->getId(),
            'user_id' => auth()->id(),
        ]);
    });

    // LOGOUT
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out']);
    });

    // REGISTRO
    Route::post('/register', [RegisterController::class, 'store']);

    // FORGOT PASSWORD
    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['status' => __($status)])
            : response()->json(['error' => __($status)], 400);
    });
    


    // RESET PASSWORD
    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => bcrypt($password)])->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['status' => __($status)])
            : response()->json(['error' => __($status)], 400);
    });

    // REDIRECCIÓN PARA VISTA DE RESET PASSWORD (Vue)
    Route::get('/reset-password/{token}', function ($token) {
        $email = request('email');
        return redirect("/auth/resetPassword/{$token}?email={$email}");
    })->middleware('guest')->name('password.reset');
});

// RUTA CATCH-ALL para SPA Vue
Route::get('/{any}', function () {
    return view('app'); // o 'welcome' según tu setup
})->where('any', '.*');
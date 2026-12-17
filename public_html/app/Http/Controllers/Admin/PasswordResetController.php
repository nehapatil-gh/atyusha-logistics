<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

/**
 * Lets an admin who forgot their password set a new one through an emailed link.
 */
class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('admin.forgot-password');
    }

    /**
     * Email a reset link. The response is the same whether or not the address belongs to an admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'string', 'email']]);

        Password::sendResetLink(['email' => strtolower($validated['email']), 'is_admin' => true]);

        return back()->with('status', 'If that email belongs to an admin account, a password reset link has been sent to it. The link expires in 60 minutes.');
    }

    public function edit(Request $request, string $token): View
    {
        return view('admin.reset-password', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::min(12)],
        ]);

        $status = Password::reset(
            [...$validated, 'email' => strtolower($validated['email']), 'password_confirmation' => $request->input('password_confirmation'), 'is_admin' => true],
            function (User $user, string $password): void {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
        }

        return redirect()->route('admin.login')->with('status', 'Your password has been reset. You can now sign in.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Admin accounts. Every change requires the signed-in admin's current password.
 */
class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'admins' => User::query()->where('is_admin', true)->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['admin' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(new User));

        $admin = new User;
        $admin->name = $validated['name'];
        $admin->email = strtolower($validated['email']);
        $admin->password = $validated['password'];
        $admin->is_admin = true;
        $admin->save();

        return redirect()->route('admin.users.index')->with('status', "Admin account created for {$admin->email}.");
    }

    public function edit(Request $request, User $user): View|RedirectResponse
    {
        abort_unless($user->is_admin === true, 404);

        if ($user->is($request->user())) {
            return redirect()->route('admin.settings.edit');
        }

        return view('admin.users.form', ['admin' => $user]);
    }

    /**
     * Update another admin. Setting a new password signs that admin out everywhere.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->is_admin === true, 404);

        $validated = $request->validate($this->rules($user));

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);

        if (filled($validated['password'] ?? null)) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('status', "Admin account {$user->email} updated.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->is_admin === true, 404);

        $request->validate(['current_password' => ['required', 'string', 'current_password']]);

        if ($user->is($request->user())) {
            return back()->withErrors(['delete' => 'You cannot delete the account you are signed in with.']);
        }

        if (User::query()->where('is_admin', true)->count() <= 1) {
            return back()->withErrors(['delete' => 'The last admin account cannot be deleted.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', "Admin account {$user->email} deleted.");
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function rules(User $admin): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($admin)],
            'password' => [$admin->exists ? 'nullable' : 'required', 'string', 'confirmed', Password::min(12)],
        ];
    }
}

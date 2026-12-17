<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('admin:create {email : The email address the admin signs in with} {--name=Administrator : The name to show for a new admin}')]
#[Description('Create an admin panel account, or give an existing user admin access and a new password')]
class CreateAdminUser extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $password = (string) $this->secret('Password (at least 12 characters)');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password, 'password_confirmation' => (string) $this->secret('Confirm password')],
            ['email' => ['required', 'email:rfc', 'max:255'], 'password' => ['required', 'confirmed', Password::min(12)]],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $isNewUser = ! $user->exists;

        if ($isNewUser) {
            $user->name = (string) $this->option('name');
        }

        $user->password = $password;
        $user->is_admin = true;
        $user->save();

        $this->components->info($isNewUser
            ? "Admin account created for {$email}. Sign in at ".route('admin.login')
            : "{$email} is now an admin with the new password. Sign in at ".route('admin.login'));

        return self::SUCCESS;
    }
}

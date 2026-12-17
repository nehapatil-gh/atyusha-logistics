<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminAccountTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = 'a-new-long-password';

    public function test_account_pages_require_an_admin(): void
    {
        $this->get('/admin/settings')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/settings')->assertForbidden();
        $this->actingAs($user)->post('/admin/users', ['name' => 'X'])->assertForbidden();
    }

    public function test_an_admin_can_change_their_email_and_password_with_the_current_password(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'old@example.com']);

        $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertSee('Your current password');

        $this->actingAs($admin)
            ->put('/admin/settings', ['current_password' => 'wrong-password', 'email' => 'new@example.com'])
            ->assertSessionHasErrors('current_password');
        $this->assertSame('old@example.com', $admin->fresh()->email);

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'current_password' => 'password',
                'email' => 'New@Example.com',
                'password' => self::NEW_PASSWORD,
                'password_confirmation' => self::NEW_PASSWORD,
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status');

        $admin->refresh();
        $this->assertSame('new@example.com', $admin->email);
        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $admin->password));
        $this->assertNotSame(self::NEW_PASSWORD, $admin->password);

        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'new@example.com', 'password' => self::NEW_PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_an_admin_can_create_edit_and_delete_other_admins(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($admin->email);

        $this->actingAs($admin)
            ->post('/admin/users', [
                'current_password' => 'password',
                'name' => 'Second Admin',
                'email' => 'second@example.com',
                'password' => self::NEW_PASSWORD,
                'password_confirmation' => self::NEW_PASSWORD,
            ])
            ->assertRedirect(route('admin.users.index'));

        $second = User::query()->where('email', 'second@example.com')->firstOrFail();
        $this->assertTrue($second->is_admin);
        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $second->password));

        $this->actingAs($admin)
            ->put('/admin/users/'.$second->id, [
                'current_password' => 'password',
                'name' => 'Renamed Admin',
                'email' => 'second@example.com',
                'password' => 'another-long-password',
                'password_confirmation' => 'another-long-password',
            ])
            ->assertRedirect(route('admin.users.index'));

        $second->refresh();
        $this->assertSame('Renamed Admin', $second->name);
        $this->assertTrue(Hash::check('another-long-password', $second->password));

        $this->actingAs($admin)
            ->delete('/admin/users/'.$second->id, ['current_password' => 'password'])
            ->assertRedirect(route('admin.users.index'));
        $this->assertModelMissing($second);
    }

    public function test_admin_changes_require_the_current_password(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/users', ['current_password' => 'wrong-password', 'name' => 'X', 'email' => 'x@example.com', 'password' => self::NEW_PASSWORD, 'password_confirmation' => self::NEW_PASSWORD])
            ->assertSessionHasErrors('current_password');
        $this->actingAs($admin)
            ->delete('/admin/users/'.$other->id, ['current_password' => 'wrong-password'])
            ->assertSessionHasErrors('current_password');

        $this->assertDatabaseMissing('users', ['email' => 'x@example.com']);
        $this->assertModelExists($other);
    }

    public function test_the_signed_in_admin_and_the_last_admin_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $nonAdmin = User::factory()->create();

        $this->actingAs($admin)
            ->delete('/admin/users/'.$admin->id, ['current_password' => 'password'])
            ->assertSessionHasErrors('delete');
        $this->actingAs($admin)
            ->delete('/admin/users/'.$nonAdmin->id, ['current_password' => 'password'])
            ->assertNotFound();

        $this->assertModelExists($admin);
        $this->assertModelExists($nonAdmin);
    }

    public function test_an_admin_can_reset_a_forgotten_password_by_email(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create(['email' => 'owner@example.com']);
        $nonAdmin = User::factory()->create(['email' => 'visitor@example.com']);

        $this->get('/admin/login')->assertSee(route('admin.password.request'), false);
        $this->get('/admin/forgot-password')->assertOk();

        $this->post('/admin/forgot-password', ['email' => 'visitor@example.com'])->assertSessionHas('status');
        Notification::assertNothingSentTo($nonAdmin);

        $this->post('/admin/forgot-password', ['email' => 'owner@example.com'])->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($admin, ResetPassword::class, function (ResetPassword $notification) use ($admin, &$token): bool {
            $token = $notification->token;

            return str_starts_with($notification->toMail($admin)->actionUrl, route('admin.password.reset', $notification->token));
        });

        $this->get('/admin/reset-password/'.$token.'?email=owner@example.com')->assertOk()->assertSee('Choose a new password');

        $this->post('/admin/reset-password', ['token' => 'not-the-token', 'email' => 'owner@example.com', 'password' => self::NEW_PASSWORD, 'password_confirmation' => self::NEW_PASSWORD])
            ->assertSessionHasErrors('email');

        $this->post('/admin/reset-password', ['token' => $token, 'email' => 'owner@example.com', 'password' => self::NEW_PASSWORD, 'password_confirmation' => self::NEW_PASSWORD])
            ->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $admin->fresh()->password));
        $this->post('/admin/login', ['email' => 'owner@example.com', 'password' => self::NEW_PASSWORD])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_a_password_changed_elsewhere_signs_out_other_sessions(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password']);
        $this->get('/admin/dashboard')->assertOk();

        $admin->forceFill(['password' => self::NEW_PASSWORD])->save();
        $this->app['auth']->forgetGuards();

        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}

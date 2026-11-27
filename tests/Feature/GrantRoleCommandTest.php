<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use Larawell\Security\Models\Role;
use Larawell\Security\Tests\Fixtures\User;

beforeEach(function (): void {
    Role::create(['name' => 'admin', 'guard_name' => 'web']);
});

function passwordLabel(): string
{
    return (string) __('security::grant.password', ['min' => 8]);
}

it('grants a role to an account with a verified e-mail', function (): void {
    $user = User::query()->create(['name' => 'Eva', 'email' => 'eva@example.com', 'email_verified_at' => now()]);

    $this->artisan('larawell:security:grant', ['email' => 'Eva@Example.com', 'role' => 'admin'])
        ->expectsOutputToContain(__('security::grant.role_granted', ['email' => 'eva@example.com', 'role' => 'admin']))
        ->assertSuccessful();

    expect($user->fresh()?->hasRole('admin'))->toBeTrue();
});

it('refuses an unverified e-mail unless the operator verifies it', function (): void {
    $user = User::query()->create(['name' => 'Eva', 'email' => 'eva@example.com']);

    $this->artisan('larawell:security:grant', ['email' => 'eva@example.com', 'role' => 'admin'])
        ->expectsOutputToContain(__('security::grant.email_not_verified', ['email' => 'eva@example.com']))
        ->assertFailed();

    expect($user->fresh()?->hasRole('admin'))->toBeFalse();

    $this->artisan('larawell:security:grant', ['email' => 'eva@example.com', 'role' => 'admin', '--verify' => true])
        ->assertSuccessful();

    expect($user->fresh()?->hasRole('admin'))->toBeTrue()
        ->and($user->fresh()?->hasVerifiedEmail())->toBeTrue();
});

it('revokes a role', function (): void {
    $user = User::query()->create(['name' => 'Eva', 'email' => 'eva@example.com', 'email_verified_at' => now()]);
    $user->assignRole('admin');

    $this->artisan('larawell:security:grant', ['email' => 'eva@example.com', 'role' => 'admin', '--revoke' => true])
        ->assertSuccessful();

    expect($user->fresh()?->hasRole('admin'))->toBeFalse();
});

it('names the existing roles when the role is unknown', function (): void {
    User::query()->create(['name' => 'Eva', 'email' => 'eva@example.com', 'email_verified_at' => now()]);

    $this->artisan('larawell:security:grant', ['email' => 'eva@example.com', 'role' => 'owner'])
        ->expectsOutputToContain(__('security::grant.role_not_found', ['role' => 'owner', 'guard' => 'web', 'roles' => 'admin']))
        ->assertFailed();
});

it('creates nothing for an unknown e-mail without --create', function (): void {
    $this->artisan('larawell:security:grant', ['email' => 'new@example.com', 'role' => 'admin'])
        ->expectsOutputToContain(__('security::grant.user_not_found', ['email' => 'new@example.com']))
        ->assertFailed();

    expect(User::query()->count())->toBe(0);
});

it('creates the account with the password typed into the prompt', function (): void {
    $this->artisan('larawell:security:grant', ['email' => 'new@example.com', 'role' => 'admin', '--create' => true, '--verify' => true])
        ->expectsQuestion(__('security::grant.name'), 'New Admin')
        ->expectsQuestion(passwordLabel(), 'eight-88')
        ->expectsQuestion(__('security::grant.password_again'), 'eight-88')
        ->assertSuccessful();

    $user = User::query()->where('email', 'new@example.com')->firstOrFail();

    expect($user->name)->toBe('New Admin')
        ->and(Hash::check('eight-88', (string) $user->password))->toBeTrue()
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and($user->hasRole('admin'))->toBeTrue();
});

it('saves nothing when the two passwords differ', function (): void {
    $this->artisan('larawell:security:grant', ['email' => 'new@example.com', 'role' => 'admin', '--create' => true])
        ->expectsQuestion(__('security::grant.name'), 'New Admin')
        ->expectsQuestion(passwordLabel(), 'eight-88')
        ->expectsQuestion(__('security::grant.password_again'), 'eight-99')
        ->expectsOutputToContain(__('security::grant.password_mismatch'))
        ->assertFailed();

    expect(User::query()->count())->toBe(0);
});

it('refuses a password shorter than eight characters', function (): void {
    $this->artisan('larawell:security:grant', ['email' => 'new@example.com', 'role' => 'admin', '--create' => true])
        ->expectsQuestion(__('security::grant.name'), 'New Admin')
        ->expectsQuestion(passwordLabel(), 'seven-7')
        ->expectsOutputToContain(__('security::grant.password_short', ['min' => 8]))
        ->assertFailed();

    expect(User::query()->count())->toBe(0);
});

it('sets a new password of an existing account', function (): void {
    $user = User::query()->create(['name' => 'Eva', 'email' => 'eva@example.com', 'email_verified_at' => now(), 'password' => 'old-password']);

    $this->artisan('larawell:security:grant', ['email' => 'eva@example.com', 'role' => 'admin', '--password' => true])
        ->expectsQuestion(passwordLabel(), 'a-new-secret')
        ->expectsQuestion(__('security::grant.password_again'), 'a-new-secret')
        ->assertSuccessful();

    expect(Hash::check('a-new-secret', (string) $user->fresh()?->password))->toBeTrue();
});

it('ships every English text in Slovak too', function (): void {
    $lang = dirname(__DIR__, 2).'/resources/lang';

    foreach (glob($lang.'/en/*.php') ?: [] as $english) {
        expect(array_keys(require str_replace('/en/', '/sk/', $english)))->toBe(array_keys(require $english));
    }
});

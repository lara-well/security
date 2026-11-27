<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Larawell\Security\Models\Permission;
use Larawell\Security\Models\Role;
use Larawell\Security\Providers\SecurityServiceProvider;
use Larawell\Security\Tests\Fixtures\AppRole;
use Larawell\Security\Tests\Fixtures\User;

it('points spatie/laravel-permission at the models of the package', function (): void {
    expect(config('permission.models.role'))->toBe(Role::class)
        ->and(config('permission.models.permission'))->toBe(Permission::class);
});

it('keys roles, permissions and the morph columns by the key type of lara-well/base', function (): void {
    $role = Role::create(['name' => 'editor', 'guard_name' => 'web']);
    $permission = Permission::create(['name' => 'publish', 'guard_name' => 'web']);
    $user = User::query()->create(['name' => 'Eva']);

    $role->givePermissionTo($permission);
    $user->assignRole($role);

    expect(Str::isUlid((string) $role->getKey()))->toBeTrue()
        ->and(Str::isUlid((string) $permission->getKey()))->toBeTrue()
        ->and($user->fresh()?->hasRole('editor'))->toBeTrue()
        ->and($user->fresh()?->can('publish'))->toBeTrue();
});

it('keeps permission tables an application created before installing the package', function (): void {
    Role::create(['name' => 'kept', 'guard_name' => 'web']);

    /** @var Migration $migration */
    $migration = require dirname(__DIR__, 2).'/database/migrations/2026_01_01_000001_create_permission_tables.php';
    $migration->up();

    expect(Schema::hasTable('roles'))->toBeTrue()
        ->and(Role::query()->where('name', 'kept')->exists())->toBeTrue();
});

it('leaves a role model the application chose', function (): void {
    config()->set('permission.models.role', AppRole::class);

    (new SecurityServiceProvider(app()))->packageRegistered();

    expect(config('permission.models.role'))->toBe(AppRole::class)
        ->and(config('permission.models.permission'))->toBe(Permission::class);
});

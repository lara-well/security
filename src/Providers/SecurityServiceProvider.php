<?php

declare(strict_types=1);

namespace Larawell\Security\Providers;

use Illuminate\Contracts\Config\Repository;
use Larawell\Security\Console\GrantRoleCommand;
use Larawell\Security\Models\Permission;
use Larawell\Security\Models\Role;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Spatie\Permission\Models\Role as SpatieRole;

final class SecurityServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('security')
            ->hasConfigFile()
            ->hasTranslations()
            ->hasCommand(GrantRoleCommand::class)
            ->hasMigrations(['2026_01_01_000001_create_permission_tables'])
            ->runsMigrations();
    }

    /**
     * Points spatie/laravel-permission at the models of this package, unless the application
     * chose its own (for example a Role subclass with the names of its roles).
     */
    public function packageRegistered(): void
    {
        $config = $this->app->make(Repository::class);

        if (in_array($config->get('permission.models.role'), [null, SpatieRole::class], true)) {
            $config->set('permission.models.role', Role::class);
        }

        if (in_array($config->get('permission.models.permission'), [null, SpatiePermission::class], true)) {
            $config->set('permission.models.permission', Permission::class);
        }
    }
}

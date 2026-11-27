<?php

declare(strict_types=1);

namespace Larawell\Security\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Larawell\Base\Database\Keys;
use Larawell\Base\Providers\BaseServiceProvider;
use Larawell\Security\Providers\SecurityServiceProvider;
use Larawell\Security\Tests\Fixtures\User;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Permission\PermissionServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    /** @return list<class-string> */
    protected function getPackageProviders($app): array
    {
        return [BaseServiceProvider::class, PermissionServiceProvider::class, SecurityServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('cache.default', 'array');
        // spatie/laravel-activitylog is not part of the suite.
        $app['config']->set('security.log_name', null);
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('users', function ($table): void {
            Keys::primary($table);
            $table->string('name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->dateTimeTz('email_verified_at')->nullable();
            $table->dateTimeTz('created_at')->nullable();
            $table->dateTimeTz('updated_at')->nullable();
        });
    }
}

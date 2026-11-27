<?php

declare(strict_types=1);

namespace Larawell\Security\Console;

use Illuminate\Console\Command;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Spatie\Permission\Exceptions\RoleDoesNotExist;
use Spatie\Permission\Guard;
use Spatie\Permission\PermissionRegistrar;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Gives an account a role on the server, the way to make the first administrator or owner of an
 * application that has no screen for it yet. A password is typed into the prompt only, so it never
 * passes through a command line, a chat or a file.
 */
final class GrantRoleCommand extends Command
{
    protected $signature = 'larawell:security:grant
        {email : E-mail of the account}
        {role : Name of the role (it must exist for the guard of the account)}
        {--create : Create the account when there is none (asks for the name and the password)}
        {--password : Set a new password (asked twice in the prompt)}
        {--verify : Mark the e-mail as verified (the operator confirms the person owns it)}
        {--revoke : Take the role away instead}';

    protected $description = 'Grant (or revoke) a role to an account, optionally creating the account or setting its password';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->components->error((string) __('security::grant.invalid_email', ['email' => $email]));

            return self::FAILURE;
        }

        $model = $this->userModel();
        // An instance, so a guardName() of the model counts (spatie reads only properties of a class name).
        $role = $this->findRole((string) $this->argument('role'), Guard::getDefaultName(new $model));

        if ($role === null) {
            return self::FAILURE;
        }

        $user = $model::query()->where('email', $email)->first();

        if ($user === null) {
            if (! $this->option('create')) {
                $this->components->error((string) __('security::grant.user_not_found', ['email' => $email]));

                return self::FAILURE;
            }

            $user = $this->createAccount(new $model, $email);
        } elseif ($this->option('password')) {
            $user = $this->setPassword($user);
        }

        if ($user === null) {
            return self::FAILURE;
        }

        if ($this->option('verify')) {
            $this->verify($user, $email);
        }

        $roleName = (string) $role->getAttribute('name');

        if ($this->option('revoke')) {
            $this->changeRole($user, $role, revoke: true);
            $this->log($user, 'role_revoked', ['role' => $roleName]);
            $this->components->info((string) __('security::grant.role_revoked', ['email' => $email, 'role' => $roleName]));

            return self::SUCCESS;
        }

        if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            $this->components->error((string) __('security::grant.email_not_verified', ['email' => $email]));

            return self::FAILURE;
        }

        $this->changeRole($user, $role, revoke: false);
        $this->log($user, 'role_granted', ['role' => $roleName]);
        $this->components->info((string) __('security::grant.role_granted', ['email' => $email, 'role' => $roleName]));

        return self::SUCCESS;
    }

    /**
     * The account model of the application (`auth.providers.users.model`) with the roles of
     * spatie/laravel-permission.
     *
     * @return class-string<Model>
     */
    private function userModel(): string
    {
        $model = config('auth.providers.users.model');

        if (! is_string($model) || ! is_subclass_of($model, Model::class) || ! method_exists($model, 'assignRole')) {
            throw new LogicException('auth.providers.users.model must name an Eloquent model with the HasRoles trait of spatie/laravel-permission.');
        }

        return $model;
    }

    /**
     * Through the HasRoles trait of spatie/laravel-permission, which clears its cache and fires its events.
     */
    private function changeRole(Model $user, Model $role, bool $revoke): void
    {
        if (! method_exists($user, 'assignRole') || ! method_exists($user, 'removeRole')) {
            throw new LogicException($user::class.' needs the HasRoles trait of spatie/laravel-permission.');
        }

        if ($revoke) {
            $user->removeRole($role);

            return;
        }

        $user->assignRole($role);
    }

    private function findRole(string $name, string $guard): ?Model
    {
        $class = app(PermissionRegistrar::class)->getRoleClass();

        try {
            $role = $class::findByName($name, $guard);
        } catch (RoleDoesNotExist) {
            $roles = $class::query()->where('guard_name', $guard)->orderBy('name')->pluck('name')->implode(', ');
            $this->components->error((string) __('security::grant.role_not_found', ['role' => $name, 'guard' => $guard, 'roles' => $roles !== '' ? $roles : '-']));

            return null;
        }

        return $role instanceof Model ? $role : null;
    }

    private function createAccount(Model $user, string $email): ?Model
    {
        $attributes = ['email' => $email];

        if (Schema::hasColumn($user->getTable(), 'name')) {
            $attributes['name'] = text(label: (string) __('security::grant.name'), required: true);
        }

        $secret = $this->askPassword();

        if ($secret === null) {
            return null;
        }

        $user->forceFill([...$attributes, 'password' => $secret])->save();
        $this->log($user, 'account_created');
        $this->components->info((string) __('security::grant.account_created', ['email' => $email]));

        return $user;
    }

    private function setPassword(Model $user): ?Model
    {
        $secret = $this->askPassword();

        if ($secret === null) {
            return null;
        }

        $user->forceFill(['password' => $secret])->save();
        $this->log($user, 'password_set');
        $this->components->info((string) __('security::grant.password_set'));

        return $user;
    }

    /**
     * The password twice; null (and nothing saved) when the two differ.
     */
    private function askPassword(): ?string
    {
        $min = (int) config('security.min_password_length', 8);

        $secret = password(
            label: (string) __('security::grant.password', ['min' => $min]),
            required: true,
            validate: static fn (string $value): ?string => mb_strlen($value) < $min
                ? (string) __('security::grant.password_short', ['min' => $min])
                : null,
        );

        if (password(label: (string) __('security::grant.password_again'), required: true) !== $secret) {
            $this->components->error((string) __('security::grant.password_mismatch'));

            return null;
        }

        return $secret;
    }

    private function verify(Model $user, string $email): void
    {
        if ($user instanceof MustVerifyEmail) {
            if ($user->hasVerifiedEmail()) {
                return;
            }

            $user->markEmailAsVerified();
        } elseif (Schema::hasColumn($user->getTable(), 'email_verified_at') && $user->getAttribute('email_verified_at') === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        } else {
            return;
        }

        $this->log($user, 'email_verified');
        $this->components->info((string) __('security::grant.email_verified', ['email' => $email]));
    }

    /**
     * @param  array<string, string>  $properties
     */
    private function log(Model $user, string $event, array $properties = []): void
    {
        $logName = config('security.log_name');

        if (! is_string($logName) || $logName === '' || ! function_exists('activity')) {
            return;
        }

        activity($logName)
            ->performedOn($user)
            ->event($event)
            ->withProperties($properties)
            ->log($event);
    }
}

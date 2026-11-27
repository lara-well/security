# lara-well/security

Roles and permissions of [spatie/laravel-permission](https://github.com/spatie/laravel-permission) keyed like the rest of a lara-well application: the key type comes from [`lara-well/base`](https://github.com/lara-well/base) (`base.database.key_type`: `ulid` by default, `uuid` or `id`).

- The migration of the five permission tables with that key type for roles, permissions and the morph keys of the models that hold them.
- The models `Larawell\Security\Models\Role` and `Permission` (`HasKey` of lara-well/base).
- `permission.models.role` and `permission.models.permission` point at these models unless the application chose its own.

- `php artisan larawell:security:grant` gives an account a role on the server (the first administrator, a new owner), creates the account or sets its password.

What roles exist and what they may do is the application's business: name them in a subclass and point the config at it.

```php
final class Role extends \Larawell\Security\Models\Role
{
    public const string ADMIN = 'admin';
}
```

```php
// config/permission.php
'models' => [
    'permission' => Larawell\Security\Models\Permission::class,
    'role' => App\Models\Role::class,
],
```

## Granting a role

```bash
php artisan larawell:security:grant eva@example.com admin                      # existing account with a verified e-mail
php artisan larawell:security:grant eva@example.com admin --verify             # the operator confirms the e-mail first
php artisan larawell:security:grant new@example.com owner --create --verify    # asks for the name and the password
php artisan larawell:security:grant eva@example.com admin --password           # also sets a new password
php artisan larawell:security:grant eva@example.com admin --revoke
```

- The account comes from `auth.providers.users.model` (an Eloquent model with the `HasRoles` trait); the role must exist for the guard of that model, otherwise the command lists the roles there are.
- A model that implements `MustVerifyEmail` gets a role only with a verified e-mail (`--verify` marks it). For other models `--verify` fills `email_verified_at` when the column exists.
- Passwords are typed into the prompt twice and never appear on the command line; the shortest one is `security.min_password_length` (8). When the two differ nothing is saved.
- Every change is written to the activity log `security.log_name` (`security`; `null` writes none) when spatie/laravel-activitylog is installed.

## Installation

```bash
composer require lara-well/security
php artisan migrate
```

Requires PHP 8.5, Laravel 13, spatie/laravel-permission 8.5 and lara-well/base. Publish the config with `php artisan vendor:publish --tag=security-config` to change the log name or the password length. Do not publish the migration of spatie/laravel-permission: this package ships the tables. An application that created them before installing the package keeps them: the migration does nothing when the `permissions` table exists.

## Testing

```bash
composer test && composer analyse && composer format
```

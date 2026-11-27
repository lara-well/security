# lara-well/security

Roles and permissions of [spatie/laravel-permission](https://github.com/spatie/laravel-permission) keyed like the rest of a lara-well application: the key type comes from [`lara-well/base`](https://github.com/lara-well/base) (`base.database.key_type`: `ulid` by default, `uuid` or `id`).

- The migration of the five permission tables with that key type for roles, permissions and the morph keys of the models that hold them.
- The models `Larawell\Security\Models\Role` and `Permission` (`HasKey` of lara-well/base).
- `permission.models.role` and `permission.models.permission` point at these models unless the application chose its own.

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

## Installation

```bash
composer require lara-well/security
php artisan migrate
```

Requires PHP 8.5, Laravel 13, spatie/laravel-permission 8.5 and lara-well/base. Do not publish the migration of spatie/laravel-permission: this package ships the tables. An application that created them before installing the package keeps them: the migration does nothing when the `permissions` table exists.

## Testing

```bash
composer test && composer analyse && composer format
```

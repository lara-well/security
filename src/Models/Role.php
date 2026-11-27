<?php

declare(strict_types=1);

namespace Larawell\Security\Models;

use Larawell\Base\Database\Concerns\HasKey;
use Spatie\Permission\Models\Role as SpatieRole;

/**
 * Role of spatie/laravel-permission with the key type of lara-well/base. An application names its
 * roles in a subclass (constants) and points `permission.models.role` at it.
 */
class Role extends SpatieRole
{
    use HasKey;
}

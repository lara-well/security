<?php

declare(strict_types=1);

namespace Larawell\Security\Models;

use Larawell\Base\Database\Concerns\HasKey;
use Spatie\Permission\Models\Permission as SpatiePermission;

/**
 * Permission of spatie/laravel-permission with the key type of lara-well/base.
 */
class Permission extends SpatiePermission
{
    use HasKey;
}

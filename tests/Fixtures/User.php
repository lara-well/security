<?php

declare(strict_types=1);

namespace Larawell\Security\Tests\Fixtures;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Larawell\Base\Database\Concerns\HasKey;
use Spatie\Permission\Traits\HasRoles;

final class User extends Authenticatable
{
    use HasKey;
    use HasRoles;

    protected $table = 'users';

    protected $guarded = [];
}

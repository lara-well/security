<?php

declare(strict_types=1);

namespace Larawell\Security\Tests\Fixtures;

use Illuminate\Auth\MustVerifyEmail as VerifiesEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Larawell\Base\Database\Concerns\HasKey;
use Spatie\Permission\Traits\HasRoles;

final class User extends Authenticatable implements MustVerifyEmail
{
    use HasKey;
    use HasRoles;
    use VerifiesEmail;

    protected $table = 'users';

    protected $guarded = [];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['password' => 'hashed', 'email_verified_at' => 'datetime'];
    }
}

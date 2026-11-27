<?php

declare(strict_types=1);

namespace Larawell\Security\Tests\Fixtures;

use Larawell\Security\Models\Role;

final class AppRole extends Role
{
    public const string EDITOR = 'editor';
}

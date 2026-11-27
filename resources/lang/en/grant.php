<?php

declare(strict_types=1);

return [
    'invalid_email' => '":email" is not an e-mail address.',
    'user_not_found' => 'There is no account with the e-mail :email. Add --create to create it.',
    'role_not_found' => 'There is no role ":role" for the guard :guard. Roles: :roles.',
    'name' => 'Name',
    'password' => 'Password (at least :min characters)',
    'password_again' => 'Password again',
    'password_short' => 'The password needs at least :min characters.',
    'password_mismatch' => 'The two passwords differ. Nothing was saved.',
    'account_created' => 'The account :email was created.',
    'password_set' => 'The new password was saved.',
    'email_verified' => 'The e-mail :email is marked as verified.',
    'email_not_verified' => 'The e-mail :email is not verified. Add --verify when you know the person owns it.',
    'role_granted' => ':email has the role :role.',
    'role_revoked' => ':email no longer has the role :role.',
];

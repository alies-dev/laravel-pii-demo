<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @psalm-taint-source pii $email
 * @psalm-taint-source pii $phone
 */
final class User extends Authenticatable
{
    protected $hidden = ['password', 'remember_token'];
}

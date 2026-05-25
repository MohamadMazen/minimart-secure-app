<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     * By default, Laravel encrypts all cookie strings to prevent tampering and Session Hijacking.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Add specific cookie names here if you need them readable by frontend JavaScript packages
    ];
}
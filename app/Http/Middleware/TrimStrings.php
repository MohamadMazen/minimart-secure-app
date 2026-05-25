<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{
    /**
     * The names of the attributes that should not be trimmed.
     * Automatically strips accidental whitespaces from input text values, except for password values.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Do not trim password input characters, as spaces could be a deliberate part of their security key phrase
        'current_password',
        'password',
        'password_confirmation',
    ];
}
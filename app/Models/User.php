<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // HasApiTokens: Grants capabilities to issue stateless bearer API tokens for authentication
    // HasFactory: Connects the user blueprint structure with mock database model factories
    // Notifiable: Allows dispatching email notification alerts directly from the user instance
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * Restricts inputs to explicit fields to safeguard profile tables during registration form submissions.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization arrays.
     * Protects sensitive records by withholding credentials during internal debugging dumps or JSON representations.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be automatically cast to distinct data types.
     * Automates data sanitization by converting database strings into structured formats.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime', // Converts verification timestamps into Carbon date-time instances
        'password' => 'hashed',            // Guarantees passwords remain securely encrypted at all times
    ];
}
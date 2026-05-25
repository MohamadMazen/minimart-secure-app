<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Explicitly defines the allowed audit tracking metric inputs to defend against mass-assignment vulnerability risks.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'activity',
        'description',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the user record associated with the audit log entry.
     * Defines an Eloquent Relationship link mapping logs back to their respective User creators.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
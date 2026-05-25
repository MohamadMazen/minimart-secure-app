<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // HasFactory: Enables factory-driven mock records generation during software testing cycles
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Declares the precise database column names safe for mass-assignment mutations,
     * protecting the inventory database layer against unexpected payload manipulation injections.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];
}
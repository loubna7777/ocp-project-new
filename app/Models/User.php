<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ======================
    // FILLABLE FIELDS
    // ======================
    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
    ];

    // ======================
    // HIDDEN FIELDS
    // ======================
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ======================
    // CASTS
    // ======================
    protected $casts = [
        'password' => 'hashed',
    ];

    // ======================
    // SCOPES (ROLES)
    // ======================

    public function scopeLabo($query)
    {
        return $query->where('role', 'labo');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeProduction($query)
    {
        return $query->where('role', 'production');
    }
}
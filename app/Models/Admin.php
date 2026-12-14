<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticable
{
    use Notifiable;
    
    protected $table = 'admin';

    const updated_at = null;

    protected $fillable = [
        'name',
        'username',
        'password',
        'status',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array 
    {
        return [
            'status' => 'boolean',
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

?>
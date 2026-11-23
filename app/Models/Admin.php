<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;

    protected $fillable = ['nama', 'username', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /** Nama yang ditampilkan: nama lengkap, atau username kalau nama kosong. */
    public function getNamaTampilAttribute(): string
    {
        return $this->nama ?: ucfirst($this->username);
    }
}

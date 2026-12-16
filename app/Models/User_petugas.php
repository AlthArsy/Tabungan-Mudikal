<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class User_petugas extends Authenticatable
{
    protected $table = 'user_petugas';   
    protected $primaryKey = 'id_user_petugas'; 

    protected $fillable = [
        'nis',
        'nama',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function setPasswordAttribute($value)
    {
        if ($value === null || $value === '') {
            return;
        }

        $this->attributes['password'] = Hash::needsRehash($value) ? Hash::make($value) : $value;
    }

    public function petugas()
    {
        return $this->belongsTo(User_petugas::class, 'id_user_petugas', 'id_user_petugas');
    }

}
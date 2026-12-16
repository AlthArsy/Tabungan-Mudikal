<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Rekening extends Authenticatable
{
    protected $table = 'rekening';
    protected $primaryKey = 'id_rekening';
    protected $fillable = [
        'id_siswa',
        'username',
        'email',
        'password',
        'saldo',
        'tahun_daftar',
        'created_at',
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

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

}

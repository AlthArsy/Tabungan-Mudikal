<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'kode_transaksi',
        'id_rekening',
        'tanggal_transaksi',
        'jenis_transaksi',
        'nominal',
        'created_at',
        'id_user_petugas',
        'id_admin',
    ];

protected function penanggung(): Attribute
{
    return Attribute::make(
        get: function () {
            if ($this->petugas && $this->admin) {
                return 'Admin & ' . $this->petugas->nama;
            }
            if ($this->admin) {
                return 'Admin';
            }
            if ($this->petugas) {
                return $this->petugas->nama;
            }
            return '-';
        }
    );
}

    public function rekening()
    {
        return $this->belongsTo(Rekening::class, 'id_rekening', 'id_rekening');
    }

    public function petugas()
    {
        return $this->belongsTo(User_petugas::class, 'id_user_petugas', 'id_user_petugas');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaksi) {
            $transaksi->kode_transaksi = 'TRX-' . strtoupper(Str::random(10));
        });
    }
}
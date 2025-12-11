<?php

namespace App\Models;

use App\Helpers\AesService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penduduk extends Model
{
    use HasFactory;

    protected $fillable = [
        'keluarga_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'hubungan',
        'tempat_lahir',
        'tanggal_lahir',
        'usia',
        'status',
        'agama',
        'golongan_darah',
        'kewarganegaraan',
        'etnis_suku',
        'pendidikan',
        'pekerjaan',
    ];

    /**
     * Relasi: Penduduk milik satu keluarga
     */
    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class);
    }

    // --- Enkripsi Otomatis sebelum simpan ---
    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = AesService::encryptValue($value);
        $this->attributes['nik_search'] = $value; // simpan plaintext untuk pencarian
    }


    // --- Dekripsi Otomatis saat dibaca ---
    public function getNikAttribute($value)
    {
        return AesService::decryptValue($value);
    }
}

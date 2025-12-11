<?php

namespace App\Models;

use App\Helpers\AesService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Keluarga extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_keluarga',
        'nama_kepala_keluarga',
        'rw',
        'rt',
        'dusun',
        'alamat',
    ];

    /**
     * Relasi: Satu keluarga punya banyak penduduk
     */
    public function penduduks()
    {
        return $this->hasMany(Penduduk::class);
    }


    // --- Enkripsi otomatis sebelum simpan (tanpa cek '=')
    public function setKodeKeluargaAttribute($value)
    {
        if (!empty($value) && !str_contains($value, '=')) {
            $this->attributes['kode_keluarga'] = AesService::encryptValue($value);
        } else {
            $this->attributes['kode_keluarga'] = $value;
        }

        // Simpan versi plaintext untuk searchable
        $this->attributes['kode_keluarga_search'] = $value;
    }


    // --- Dekripsi otomatis saat dibaca
    public function getKodeKeluargaAttribute($value)
    {
        try {
            return AesService::decryptValue($value);
        } catch (\Exception $e) {
            return $value;
        }
    }
}

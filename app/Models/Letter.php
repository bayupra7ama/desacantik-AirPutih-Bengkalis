<?php

namespace App\Models;

use App\Helpers\AesService;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    protected $fillable = [
        'type',
        'name',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'status',
        'pekerjaan',
        'alamat',
        'details',
        'signature',
        'status_surat',
        'phone',        // <--- baru

    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
    // Decrypt NIK (kembalikan plaintext)
    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = $value ? AesService::encryptValue($value) : null;
    }

    public function setPhoneAttribute($value)
    {
        $this->attributes['phone'] = $value ? AesService::encryptValue($value) : null;
    }

    public function setAlamatAttribute($value)
    {
        $this->attributes['alamat'] = $value ? AesService::encryptValue($value) : null;
    }

    public function setSignatureAttribute($value)
    {
        $this->attributes['signature'] = $value ? AesService::encryptValue($value) : null;
    }

    public function setDetailsAttribute($value)
    {
        // details bukan cast array lagi!!
        // simpan SEBAGAI STRING terenkripsi agar tidak corrupt
        $json = json_encode($value);
        $this->attributes['details'] = AesService::encryptValue($json);
    }
    public function getDetailsDecryptedAttribute()
    {
        $cipher = $this->attributes['details'] ?? null;
        if (!$cipher)
            return [];

        $json = AesService::decryptValue($cipher);
        return json_decode($json, true) ?? [];
    }
    public function getNikDecryptedAttribute()
    {
        return AesService::decryptValue($this->nik);
    }

    public function getPhoneDecryptedAttribute()
    {
        return AesService::decryptValue($this->phone);
    }

    public function getAlamatDecryptedAttribute()
    {
        return AesService::decryptValue($this->alamat);
    }
    public function getSignatureDataUrlAttribute()
    {
        return $this->signature ? AesService::decryptValue($this->signature) : null;
    }

  

    // Jika ingin, tambahkan helper untuk cek apakah ada signature
    public function hasSignature(): bool
    {
        return (bool) $this->signature_data_url;
    }




}

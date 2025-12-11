<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Crypt;

class AesService
{
    //  Ambil kunci rahasia dari .env (yang terenkripsi)
    private static function getKey()
    {
        $encryptedKey = env('DATA_AES_KEY_ENCRYPTED');  // ambil isi dari .env
        return Crypt::decryptString($encryptedKey);     // buka enkripsinya -> hasil: 'desacantikfebi'
    }

    //  Fungsi enkripsi nilai (contoh: NIK)
    public static function encryptValue($value)
    {
        $key = hash('sha256', self::getKey(), true); // ubah key jadi 32-byte
        $iv = random_bytes(openssl_cipher_iv_length('AES-256-CBC')); // generate IV random
        $encrypted = openssl_encrypt($value, 'AES-256-CBC', $key, 0, $iv); // enkripsi data
        return base64_encode($iv . $encrypted); // gabungkan IV + ciphertext jadi base64
    }

    // Fungsi dekripsi nilai (balikin ke teks asli)
    public static function decryptValue($encryptedValue)
    {
        try {
            $key = hash('sha256', self::getKey(), true);

            // Decode base64
            $data = base64_decode($encryptedValue, true);
            if ($data === false) {
                // Jika gagal decode (bukan base64), berarti memang plaintext lama
                return $encryptedValue;
            }

            $ivLength = openssl_cipher_iv_length('AES-256-CBC');

            // Jika data terlalu pendek untuk punya IV → kemungkinan data lama
            if (strlen($data) <= $ivLength) {
                return $encryptedValue; // tampilkan apa adanya
            }

            // Ambil IV & ciphertext
            $iv = substr($data, 0, $ivLength);
            $cipherText = substr($data, $ivLength);

            // Coba dekripsi
            $decrypted = openssl_decrypt($cipherText, 'AES-256-CBC', $key, 0, $iv);

            // Kalau gagal decrypt (misalnya format lama), tampilkan plaintext
            return $decrypted ?: $encryptedValue;
        } catch (\Throwable $e) {
            return $encryptedValue;
        }
    }
}

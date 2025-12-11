<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Penduduk;
use App\Models\Keluarga;
use App\Helpers\AesService;

class RefreshSearchColumns extends Command
{
    protected $signature = 'data:refresh-search';
    protected $description = 'Isi ulang kolom plaintext untuk pencarian dari data terenkripsi';

    public function handle()
    {
        $this->info('🔁 Memperbarui data keluarga...');
        foreach (Keluarga::all() as $kel) {
            try {
                $decoded = AesService::decryptValue($kel->getRawOriginal('kode_keluarga'));
                $kel->update(['kode_keluarga_search' => $decoded]);
            } catch (\Exception $e) {
                // skip
            }
        }

        $this->info('🔁 Memperbarui data penduduk...');
        foreach (Penduduk::all() as $p) {
            try {
                $decoded = AesService::decryptValue($p->getRawOriginal('nik'));
                $p->update(['nik_search' => $decoded]);
            } catch (\Exception $e) {
                // skip
            }
        }

        $this->info('✅ Kolom searchable berhasil diperbarui!');
    }
}

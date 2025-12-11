<?php

namespace App\Imports;

use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Helpers\AesService;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PendudukImport implements ToCollection, WithHeadingRow
{
    public $imported = 0;
    public $duplicates = 0;
    public $errors = 0;

    protected $existingNiks = [];
    protected $keluargaCache = [];

    public function __construct()
    {
        // 🧠 Ambil semua NIK (plaintext hasil dekripsi)
        $this->existingNiks = Penduduk::all()
            ->map(fn($p) => $p->nik) // getter sudah auto decrypt
            ->filter()
            ->toArray();

        // 🧩 Cache semua keluarga (id => kode_keluarga didekripsi)
        $this->keluargaCache = Keluarga::all()->mapWithKeys(function ($kel) {
            try {
                $decoded = AesService::decryptValue($kel->kode_keluarga);
                return [$decoded => $kel];
            } catch (\Exception $e) {
                return [];
            }
        })->toArray();
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                // 🔹 Normalisasi key
                $normalized = [];
                foreach ($row as $key => $value) {
                    $key = strtolower(trim($key));
                    $key = str_replace([' ', '/', '.'], '_', $key);
                    $normalized[$key] = trim($value);
                }
                $row = $normalized;

                // 🧩 Skip baris tanpa NIK
                if (empty($row['n_i_k'])) {
                    $this->errors++;
                    Log::warning("⚠️ Lewati baris tanpa NIK");
                    continue;
                }

                // 🧩 Cek duplikat NIK (plaintext)
                if (in_array($row['n_i_k'], $this->existingNiks)) {
                    $this->duplicates++;
                    Log::info("Lewati duplikat NIK: {$row['n_i_k']}");
                    continue;
                }

                // 1️⃣ Cek atau buat keluarga (hindari duplikat)
                $kodeKkPlain = trim($row['kode_keluarga'] ?? '', "'");
                $keluarga = $this->keluargaCache[$kodeKkPlain] ?? null;

                if (!$keluarga) {
                    // belum ada, buat baru
                    $keluarga = Keluarga::create([
                        'kode_keluarga' => AesService::encryptValue($kodeKkPlain),
                        'nama_kepala_keluarga' => $row['nama_kepala_keluarga'] ?? '-',
                        'rw' => $row['rw'] ?? null,
                        'rt' => $row['rt'] ?? null,
                        'dusun' => $row['dusun'] ?? null,
                        'alamat' => $row['alamat'] ?? null,
                    ]);
                    $this->keluargaCache[$kodeKkPlain] = $keluarga;
                }

                // 2️⃣ Parsing tanggal lahir (format fleksibel)
                $tanggalLahir = null;
                if (!empty($row['tanggal_lahir'])) {
                    $tgl = $row['tanggal_lahir'];
                    try {
                        if (is_numeric($tgl)) {
                            $tanggalLahir = Date::excelToDateTimeObject($tgl)->format('Y-m-d');
                        } else {
                            $tgl = trim(str_replace(["'", '"', ' ', '&nbsp;'], '', $tgl));
                            $formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d', 'm/d/Y'];
                            foreach ($formats as $format) {
                                try {
                                    $tanggalLahir = Carbon::createFromFormat($format, $tgl)->format('Y-m-d');
                                    break;
                                } catch (\Exception $e) {
                                    // skip
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        Log::warning("❌ Error parsing tanggal: $tgl");
                    }
                }

                // 3️⃣ Simpan penduduk
                Penduduk::create([
                    'keluarga_id' => $keluarga->id,
                    'nik' => $row['n_i_k'],
                    'nama' => $row['nama_anggota_keluarga'] ?? '-',
                    'jenis_kelamin' => ucfirst(strtolower($row['jenis_kelamin'] ?? 'Laki-laki')),
                    'hubungan' => $row['hubungan'] ?? null,
                    'tempat_lahir' => $row['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $tanggalLahir,
                    'usia' => $row['usia'] ?? null,
                    'status' => $row['status'] ?? null,
                    'agama' => $row['agama'] ?? null,
                    'golongan_darah' => $row['gdarah'] ?? null,
                    'kewarganegaraan' => $row['kewarganegaraan'] ?? 'Indonesia',
                    'etnis_suku' => $row['etnis__suku'] ?? null,
                    'pendidikan' => $row['pendidikan'] ?? null,
                    'pekerjaan' => $row['pekerjaan'] ?? null,
                ]);

                $this->imported++;
                $this->existingNiks[] = $row['n_i_k'];
            } catch (\Exception $e) {
                $this->errors++;
                Log::error('❌ Gagal import baris: ' . $e->getMessage(), ['row' => $row]);
            }
        }
    }

    public function getSummaryMessage(): string
    {
        $msg = "✅ {$this->imported} data berhasil diimport.";
        if ($this->duplicates > 0) $msg .= "\n⚠️ {$this->duplicates} data duplikat dilewati.";
        if ($this->errors > 0) $msg .= "\n❌ {$this->errors} baris gagal diproses.";
        return $msg;
    }
}

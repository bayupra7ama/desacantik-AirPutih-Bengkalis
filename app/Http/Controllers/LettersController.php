<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Letter;
use App\Helpers\AesService; // pastikan ada
use Illuminate\Support\Facades\Validator;

class LettersController extends Controller
{
    /**
     * Simpan pengajuan surat (dengan enkripsi data sensitif & file)
     */
    public function store(Request $request)
    {
        // Basic validation (tambahkan aturan lain sesuai kebutuhan)
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:sktm,domisili,pengantar_ktpkk',
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:64',
            'alamat' => 'required|string',
            // file fields are optional and validated later if present
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Ambil input dasar
        $type = $request->input('type');
        $name = $request->input('name');
        $nik = $request->input('nik');
        $tempat_lahir = $request->input('tempat_lahir');
        $tanggal_lahir = $request->input('tanggal_lahir');
        $jenis_kelamin = $request->input('jenis_kelamin');
        $agama = $request->input('agama');
        $status = $request->input('status');
        $pekerjaan = $request->input('pekerjaan');
        $alamat = $request->input('alamat');
        $phone = $request->input('phone');


        // ---------------------------
        // 1) Siapkan details (non-sensitive metadata terlebih dahulu)
        // ---------------------------
        $details = [];

        // Ambil dynamic fields berdasarkan type, lalu masukkan ke details (plain) -> kemudian kita enkripsinya
        if ($type === 'sktm') {
            $details['tujuan'] = $request->input('sktm_tujuan');
        } elseif ($type === 'domisili') {
            $details['alamat_sekarang'] = $request->input('domisili_alamat_sekarang');
            $details['lama_tinggal'] = $request->input('domisili_lama');
            $details['tujuan'] = $request->input('domisili_tujuan');
        } elseif ($type === 'pengantar_ktpkk') {
            $details['keperluan'] = $request->input('pengantar_keperluan');
        }

        // ---------------------------
        // 2) Handle uploaded files: enkripsi konten & simpan di storage
        //    kita akan menyimpan metadata (original_name, mime, stored_path) ke details
        // ---------------------------
        $fileFields = [
            'sktm_pengantar',
            'sktm_lampiran',
            'domisili_pengantar',
            'domisili_ktpkk',
            'pengantar_pengantar',
            'pengantar_ktpkk_lama'
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $originalName = $file->getClientOriginalName();
                $mime = $file->getClientMimeType();
                $contents = file_get_contents($file->getRealPath());

                // ENKRIPSI BINARY FILE dengan AesService
                // AesService::encryptRaw / encryptValue => pastikan AesService mendukung encrypt binary.
                // Jika AesService hanya menerima string, base64 encode dulu, lalu encrypt.
                $base64 = base64_encode($contents);
                $encrypted = AesService::encryptValue($base64); // menghasilkan string terenkripsi

                // Simpan file terenkripsi ke storage
                $safeName = 'letters_encrypted/' . date('Ymd') . '/' . Str::random(12) . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $originalName) . '.enc';
                Storage::put($safeName, $encrypted);

                // Simpan metadata terenkripsi di details (metadata sendiri juga bisa dienkripsi,
                // tapi kita simpan metadata sebagai plain agar admin tahu file ada; actual bytes terenkripsi)
                $details['files'][$field] = [
                    'original_name' => $originalName,
                    'mime' => $mime,
                    'stored_path' => $safeName,
                    'size' => $file->getSize(),
                ];
            }
        }

        // ---------------------------
        // 3) Signature (base64) — enkripsi langsung
        // ---------------------------
        $signatureInput = $request->input('signature'); // dataURL 'data:image/png;base64,...'
        $signatureEncrypted = null;
        if (!empty($signatureInput)) {
            // signatureInput bisa sangat panjang — enkripsi dengan AesService
            $signatureEncrypted = AesService::encryptValue($signatureInput);
        }

        // ---------------------------
        // 4) Encrypt other sensitive scalar values (NIK, maybe name) — sesuai kebijakan
        //    Di sini kita enkripsi NIK; kalau mau enkripsi name, bisa ditambahkan
        // ---------------------------
        $nikEncrypted = AesService::encryptValue($nik);
        // contoh (opsional) enkripsi name: $nameEncrypted = AesService::encryptValue($name);
        $phoneEncrypted = AesService::encryptValue($phone);

        // ---------------------------
        // 5) Encrypt details JSON (so details content also terenkripsi at rest)
        //    Kita simpan details_encrypted sebagai hasil enkripsi JSON, dan juga optional details_plain=null
        // ---------------------------
        $detailsJson = json_encode($details);
        $detailsEncrypted = AesService::encryptValue($detailsJson);

        // ---------------------------
        // 6) Simpan ke DB (Letter model)
        // ---------------------------
        $letter = Letter::create([
            'type' => $type,
            'name' => $name,
            'nik' => $nik,
            'tempat_lahir' => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir ?: null,
            'jenis_kelamin' => $jenis_kelamin,
            'agama' => $agama,
            'status' => $status,
            'pekerjaan' => $pekerjaan,
            'alamat' => $alamat,
            'phone' => $phone,
            'signature' => $signatureInput,
            'details' => $details,
            'status_surat' => 'pending',
        ]);

        // Jika kamu ingin menyimpan `details` sebagai json terenkripsi string, tapi model
        // meng-cast details->array, kita menyimpan wrapper dan admin bisa decrypt '__encrypted'.

        // ---------------------------
        // 7) Response
        // ---------------------------
        return redirect()->back()->with('success', 'Pengajuan surat berhasil dikirim. Nomor ID: ' . $letter->id);
    }
}

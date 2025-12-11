<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Letter;
use App\Helpers\AesService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LetterFilesController extends Controller
{
    /**
     * Download decrypted file (stored_path is in letter->details->files)
     * field = the file field key, e.g. 'sktm_pengantar'
     */
    public function download(Letter $letter, $field)
    {
        $details = $letter->details_decrypted;

        if (!isset($details['files'][$field]['stored_path'])) {
            abort(404, 'File tidak ditemukan');
        }

        $meta = $details['files'][$field];
        $storedPath = $meta['stored_path'];

        // Ambil file terenkripsi
        $enc = Storage::get($storedPath);

        // decrypt -> hasil base64
        $base64 = AesService::decryptValue($enc);
        if (!$base64) {
            abort(500, 'Gagal decrypt file');
        }

        $binary = base64_decode($base64);
        $mime = $meta['mime'] ?? 'application/octet-stream';
        $filename = $meta['original_name'] ?? 'file';

        // Cek apakah request datang dari <iframe> (preview)
        $isPreview = request()->query('preview') == 1;

        if ($isPreview) {
            // Tampilkan inline PDF/gambar agar bisa muncul di iframe
            return response($binary, 200, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        }

        // Jika tidak ada ?preview=1 → download file
        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => $mime,
        ]);
    }


    /**
     * Return signature image (decrypted) as image/png response
     */
    public function signature(Letter $letter)
    {
        $dataUrl = $letter->signature_data_url; // decrypted data URL
        if (!$dataUrl)
            abort(404, 'Signature not found');

        // dataURL like "data:image/png;base64,...."
        if (preg_match('/^data:(image\/[a-zA-Z]+);base64,(.+)$/', $dataUrl, $m)) {
            $mime = $m[1];
            $base64 = $m[2];
            $binary = base64_decode($base64);
            return response($binary, 200, ['Content-Type' => $mime]);
        }

        abort(415, 'Invalid signature format');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicLetterController extends Controller
{
    /**
     * Tampilkan Halaman Form Pengajuan Surat
     */
    public function create()
    {
        return view('public.letters.create');
     
    }
}

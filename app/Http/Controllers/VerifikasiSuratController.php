<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VerifikasiSuratController extends Controller
{
    /** Halaman ini terbuka untuk umum, jadi isi surat dan nama pegawai tidak ditampilkan. */
    public function __invoke(Request $request): View
    {
        $kode = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $this->saringan($request, 'kode')));

        return view('verifikasi.index', [
            'kode' => $kode,
            'surat' => $kode === '' ? null : RiwayatSurat::query()
                ->with('template')
                ->whereIn('status_surat', RiwayatSurat::STATUS_SUDAH_TERBIT)
                ->where('kode_verifikasi', $kode)
                ->first(),
        ]);
    }
}

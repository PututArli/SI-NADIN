<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

abstract class Controller
{
    /** Saringan di alamat halaman bisa diubah siapa saja; bentuk selain teks dianggap kosong. */
    protected function saringan(Request $request, string $kunci): string
    {
        $nilai = $request->query($kunci);

        return is_string($nilai) ? trim($nilai) : '';
    }

    /** Tanggal berformat selain YYYY-MM-DD dianggap kosong. */
    protected function saringanTanggal(Request $request, string $kunci): string
    {
        $nilai = $this->saringan($request, $kunci);

        return Carbon::hasFormat($nilai, 'Y-m-d') ? $nilai : '';
    }
}

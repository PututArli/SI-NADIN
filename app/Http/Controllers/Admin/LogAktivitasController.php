<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAktivitasController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = [
            'search' => $this->saringan($request, 'search'),
            'kelompok' => $this->saringan($request, 'kelompok'),
            'tanggal_dari' => $this->saringanTanggal($request, 'tanggal_dari'),
            'tanggal_sampai' => $this->saringanTanggal($request, 'tanggal_sampai'),
        ];

        $daftar = LogAktivitas::query()
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $like = '%' . $filters['search'] . '%';
                $query->where(fn ($sub) => $sub
                    ->where('nama_pelaku', 'like', $like)
                    ->orWhere('keterangan', 'like', $like)
                    ->orWhere('ip', 'like', $like));
            })
            ->when($filters['kelompok'] !== '', fn ($query) => $query->where('kelompok', $filters['kelompok']))
            ->when($filters['tanggal_dari'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $filters['tanggal_dari']))
            ->when($filters['tanggal_sampai'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $filters['tanggal_sampai']))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.log.index', ['daftar' => $daftar, 'filters' => $filters]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPengerjaan;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class RiwayatPengerjaanController extends Controller
{
    public function index()
    {
        $penggunaId = Auth::id();

        $riwayat = RiwayatPengerjaan::where('pengguna_id', $penggunaId)
            ->orderByDesc('tanggal_pengerjaan')
            ->get();

        // Hitung dari seluruh tugas milik pengguna
        $total = Tugas::where('pengguna_id', $penggunaId)->count();

        $selesai = Tugas::where('pengguna_id', $penggunaId)
            ->where('status', 'selesai')
            ->count();

        $belum = $total - $selesai;

        $progres = $total > 0
            ? round(($selesai / $total) * 100)
            : 0;

        return view('riwayat.index', compact(
            'riwayat',
            'total',
            'selesai',
            'belum',
            'progres'
        ));
    }
}

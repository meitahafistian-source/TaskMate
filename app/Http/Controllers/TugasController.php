<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\MataKuliah;
use App\Models\RevisiTugas;
use App\Models\RiwayatPengerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $tugas = Tugas::with(['mataKuliah', 'revisi'])
            ->where('pengguna_id', $userId)
            ->latest()
            ->get();

        $mataKuliah = MataKuliah::where('pengguna_id', $userId)
            ->orderBy('nama_matkul')
            ->get();

        return view('tugas.index', compact(
            'tugas',
            'mataKuliah'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|integer',
            'nama_tugas' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,selesai',
        ]);

        $mataKuliah = MataKuliah::where('id', $data['mata_kuliah_id'])
            ->where('pengguna_id', Auth::id())
            ->firstOrFail();

        $data['pengguna_id'] = Auth::id();
        $data['mata_kuliah_id'] = $mataKuliah->id;
        $data['nama_tugas'] = $data['nama_tugas'] ?: mb_substr($data['deskripsi'], 0, 255);
        $data['progress'] = $data['status'] === 'selesai' ? 100 : 0;

        $tugas = Tugas::create($data);

        $this->catatRiwayat($tugas);

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function updateStatus(Request $request, int $id)
    {
        $tugas = Tugas::where('pengguna_id', Auth::id())
            ->findOrFail($id);

        $tugas->status = $tugas->status === 'belum'
            ? 'selesai'
            : 'belum';

        $this->syncProgress($tugas);
        $tugas->save();
        $this->catatRiwayat($tugas);

        return redirect()->route('tugas.index')
            ->with('success', 'Status tugas berhasil diperbarui!');
    }

    public function updateProgress(Request $request, int $id)
    {
        // Progress dihitung otomatis dari status tugas & revisi.
        $tugas = Tugas::where('pengguna_id', Auth::id())
            ->findOrFail($id);

        $this->syncProgress($tugas);
        $tugas->save();
        $this->catatRiwayat($tugas);

        return redirect()->route('tugas.index')
            ->with('success', 'Progress tugas diperbarui otomatis.');
    }

    public function storeRevisi(Request $request, int $id)
    {
        $tugas = Tugas::where('pengguna_id', Auth::id())
            ->findOrFail($id);

        $data = $request->validate([
            'catatan' => 'required|string',
            'deadline' => 'nullable|date',
        ]);

        $nomor = ((int) $tugas->revisi()->max('nomor_revisi')) + 1;

        RevisiTugas::create([
            'tugas_id' => $tugas->id,
            'nomor_revisi' => $nomor,
            'catatan' => $data['catatan'],
            'deadline' => $data['deadline'] ?? null,
            'status' => 'belum',
        ]);

        $this->syncProgress($tugas);
        $tugas->save();

        return redirect()->route('tugas.index')
            ->with('success', 'Revisi tugas berhasil ditambahkan!');
    }

    public function updateRevisi(Request $request, int $id)
    {
        $revisi = RevisiTugas::whereHas('tugas', function ($q) {
            $q->where('pengguna_id', Auth::id());
        })->findOrFail($id);

        $revisi->status = $revisi->status === 'belum' ? 'selesai' : 'belum';
        $revisi->save();

        $tugas = $revisi->tugas;
        $this->syncProgress($tugas);
        $tugas->save();
        $this->catatRiwayat($tugas);

        return redirect()->route('tugas.index')
            ->with('success', 'Status revisi berhasil diperbarui!');
    }

    public function destroyRevisi(int $id)
    {
        $revisi = RevisiTugas::whereHas('tugas', function ($q) {
            $q->where('pengguna_id', Auth::id());
        })->findOrFail($id);

        $tugas = $revisi->tugas;
        $revisi->delete();

        $this->syncProgress($tugas);
        $tugas->save();
        $this->catatRiwayat($tugas);

        return redirect()->route('tugas.index')
            ->with('success', 'Revisi berhasil dihapus!');
    }

    public function destroy(int $id)
    {
        $tugas = Tugas::where('pengguna_id', Auth::id())
            ->findOrFail($id);

        $tugas->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }

    private function syncProgress(Tugas $tugas): void
    {
        $totalRevisi = $tugas->revisi()->count();
        $selesaiRevisi = $tugas->revisi()->where('status', 'selesai')->count();
        $totalItems = 1 + $totalRevisi; // 1 = tugas utama
        $doneItems = ($tugas->status === 'selesai' ? 1 : 0) + $selesaiRevisi;

        $tugas->progress = (int) round(($doneItems / $totalItems) * 100);
    }

    private function catatRiwayat(Tugas $tugas): void
    {
        if ($tugas->status !== 'selesai') {
            return;
        }

        RiwayatPengerjaan::updateOrCreate(
            [
                'pengguna_id' => $tugas->pengguna_id,
                'tugas_id' => $tugas->id,
            ],
            [
                'nama_tugas' => $tugas->nama_tugas ?: $tugas->deskripsi,
                'status' => 'selesai',
                'tanggal_pengerjaan' => now(),
            ]
        );
    }
}


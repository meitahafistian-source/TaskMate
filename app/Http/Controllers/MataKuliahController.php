<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mataKuliah = MataKuliah::where('pengguna_id', Auth::id())
            ->latest()
            ->get();

        return view('mata_kuliah.index', compact('mataKuliah'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_matkul' => 'required|string|max:255',
            'dosen' => 'required|string|max:255',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        $data['pengguna_id'] = Auth::id();

        MataKuliah::create($data);

        return redirect()->route('mata_kuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $mataKuliah = MataKuliah::where('id', $id)
            ->where('pengguna_id', Auth::id())
            ->firstOrFail();

        $data = $request->validate([
            'nama_matkul' => 'required|string|max:255',
            'dosen' => 'required|string|max:255',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        $mataKuliah->update($data);

        return redirect()->route('mata_kuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $mataKuliah = MataKuliah::where('id', $id)
            ->where('pengguna_id', Auth::id())
            ->firstOrFail();

        $mataKuliah->delete();

        return redirect()->route('mata_kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}


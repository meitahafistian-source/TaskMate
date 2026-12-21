<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \Illuminate\Database\Eloquent\Model $user */
        $user = Auth::user();

        $data = $request->validate([
            'nama_pengguna' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('pengguna', 'email')->ignore($user->id),
            ],
            'bio' => 'nullable|string|max:500',   // hapus jika tidak pakai kolom ini
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // hapus jika tidak pakai foto
        ]);

        // Upload foto (opsional)
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('profile', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi password sebelum menghapus akun
        $request->validate([
            'password' => 'required|current_password',
        ]);

        // Hapus foto profil jika ada
        if (!empty($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        // Logout user sebelum menghapus akun
        Auth::logout();

        // Hapus akun pengguna
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => 'nullable|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 huruf.',
            'current_password.required_with' => 'Isi kata sandi lama untuk menggantinya.',
            'current_password.current_password' => 'Kata sandi lama salah.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Ulangan kata sandi tidak sama.',
            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.mimes' => 'Foto harus JPG atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah, coba berkas yang lebih kecil.',
        ]);

        $user = $request->user();
        $user->name = $validated['name'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        if ($request->hasFile('photo')) {
            $berkas = $request->file('photo');
            $namaAsli = Str::slug(pathinfo($berkas->getClientOriginalName(), PATHINFO_FILENAME));
            $namaBaru = now()->format('YmdHis') . '-' . $namaAsli . '.' . $berkas->extension();
            $berkas->move(public_path('uploads/profil'), $namaBaru);

            if ($user->photo) {
                File::delete(public_path('uploads/profil/' . $user->photo));
            }

            $user->photo = $namaBaru;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}

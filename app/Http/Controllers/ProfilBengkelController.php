<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilBengkel;

class ProfilBengkelController extends Controller
{
    public function edit()
    {
        $profil = ProfilBengkel::first();

        if (!$profil) {
            $profil = new ProfilBengkel();
        }

        return view('admin.profil-bengkel', compact('profil'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'slogan'    => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'sejarah'   => 'nullable|string',
            'visi'      => 'nullable|string',
            'misi'      => 'nullable|string',
            'alamat'    => 'nullable|string',
            'telepon'   => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:100',
        ]);

        $data = [
            'nama_bengkel' => $validated['nama_toko'],
            'slogan'       => $validated['slogan'] ?? null,
            'deskripsi'    => $validated['deskripsi'] ?? null,
            'sejarah'      => $validated['sejarah'] ?? null,
            'visi'         => $validated['visi'] ?? null,
            'misi'         => $validated['misi'] ?? null,
            'alamat'       => $validated['alamat'] ?? null,
            'whatsapp'     => $validated['telepon'] ?? null,
            'email'        => $validated['email'] ?? null,
        ];

        $profil = ProfilBengkel::first();

        if ($profil) {
            $profil->update($data);
        } else {
            ProfilBengkel::create($data);
        }

        return redirect()
            ->route('admin.profil-bengkel')
            ->with('success', 'Profil berhasil disimpan!');
    }
}
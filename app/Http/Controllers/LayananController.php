<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $layanan = Layanan::latest()->get();
        $layananEdit = null;

        if ($request->filled('edit')) {
            $layananEdit = Layanan::findOrFail($request->edit);
        }

        return view('admin.layanan', compact('layanan', 'layananEdit'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga_min' => 'required|integer|min:0|max:999999999999',
            'harga_max' => 'required|integer|min:0|max:999999999999|gte:harga_min',
            'deskripsi' => 'nullable|string',
        ], [
            'harga_max.gte' => 'Harga maksimal harus sama dengan atau lebih besar dari harga minimal.',
        ]);

        Layanan::create($validated);

        return redirect()->route('admin.layanan')
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga_min' => 'required|integer|min:0|max:999999999999',
            'harga_max' => 'required|integer|min:0|max:999999999999|gte:harga_min',
            'deskripsi' => 'nullable|string',
        ], [
            'harga_max.gte' => 'Harga maksimal harus sama dengan atau lebih besar dari harga minimal.',
        ]);

        Layanan::findOrFail($id)->update($validated);

        return redirect()->route('admin.layanan')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Layanan::findOrFail($id)->delete();

        return redirect()->route('admin.layanan')
            ->with('success', 'Layanan berhasil dihapus!');
    }
}

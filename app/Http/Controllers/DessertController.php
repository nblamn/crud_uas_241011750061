<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class DessertController extends Controller
{
    public function index()
{
    $desserts = Dessert::latest()->get();
    $kategoris = Dessert::select('kategori')->distinct()->pluck('kategori');
    return view('desserts.index', compact('desserts', 'kategoris'));
}

    public function create()
    {
        return view('desserts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dessert' => 'required|string|max:100',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'komposisi'    => 'required|string',
            'harga'        => 'required|numeric|min:0',
            'kategori'     => 'required|string|max:50',
        ], [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'nama_dessert.max'      => 'Nama dessert maksimal 100 karakter.',
            'gambar.image'          => 'File harus berupa gambar.',
            'gambar.mimes'          => 'Format gambar: jpg, jpeg, png, webp.',
            'gambar.max'            => 'Ukuran gambar maksimal 2MB.',
            'komposisi.required'    => 'Komposisi wajib diisi.',
            'harga.required'        => 'Harga wajib diisi.',
            'harga.numeric'         => 'Harga harus berupa angka.',
            'harga.min'             => 'Harga tidak boleh negatif.',
            'kategori.required'     => 'Kategori wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('desserts', 'public');
        }

        Dessert::create($validated);
        return redirect()->route('desserts.index')
            ->with('success', 'Data dessert berhasil ditambahkan!');
    }

    public function show(Dessert $dessert)
    {
        return view('desserts.show', compact('dessert'));
    }

    public function edit(Dessert $dessert)
    {
        return view('desserts.edit', compact('dessert'));
    }

    public function update(Request $request, Dessert $dessert)
    {
        $validated = $request->validate([
            'nama_dessert' => 'required|string|max:100',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'komposisi'    => 'required|string',
            'harga'        => 'required|numeric|min:0',
            'kategori'     => 'required|string|max:50',
        ], [
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'gambar.image'          => 'File harus berupa gambar.',
            'gambar.mimes'          => 'Format gambar: jpg, jpeg, png, webp.',
            'gambar.max'            => 'Ukuran gambar maksimal 2MB.',
            'komposisi.required'    => 'Komposisi wajib diisi.',
            'harga.required'        => 'Harga wajib diisi.',
            'harga.numeric'         => 'Harga harus berupa angka.',
            'kategori.required'     => 'Kategori wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($dessert->gambar) {
                Storage::disk('public')->delete($dessert->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('desserts', 'public');
        } else {
            unset($validated['gambar']);
        }

        $dessert->update($validated);
        return redirect()->route('desserts.index')
            ->with('success', 'Data dessert berhasil diperbarui!');
    }

    public function destroy(Dessert $dessert)
    {
        if ($dessert->gambar) {
            Storage::disk('public')->delete($dessert->gambar);
        }
        $dessert->delete();
        return redirect()->route('desserts.index')
            ->with('success', 'Data dessert berhasil dihapus!');
    }

    public function exportPdf()
    {
        $desserts = Dessert::latest()->get();
        $pdf = Pdf::loadView('desserts.pdf', compact('desserts'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-data-dessert.pdf');
    }
}
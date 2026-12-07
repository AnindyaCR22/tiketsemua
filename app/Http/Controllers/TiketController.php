<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class TiketController extends Controller
{
    public function index(Request $request)
    {
        $query = Tiket::with('kategori');

        // 1. SEARCH
        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }

        // 2. FILTER KATEGORI
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // 3. SORTING HARGA
        if ($request->urut === 'termahal') {
            $query->orderBy('harga', 'desc');
        } elseif ($request->urut === 'termurah') {
            $query->orderBy('harga', 'asc');
        } else {
            $query->latest();
        }

        // 4. PAGINATION (ambil hasil di akhir)
        $tikets = $query->paginate(3)->withQueryString();

        // 5. AGGREGATE (dihitung dari semua data, bukan hanya halaman ini)
        $jumlahTiket = Tiket::count();
        $totalStok   = Tiket::sum('stok');
        $nilaiStok   = Tiket::selectRaw('SUM(harga * stok) as total')->value('total');

        return view('tiket.index', [
            'tikets'      => $tikets,
            'kategoris'   => Kategori::all(),
            'jumlahTiket' => $jumlahTiket,
            'totalStok'   => $totalStok,
            'nilaiStok'   => $nilaiStok,
        ]);
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('tiket.create', ['kategoris' => $kategoris]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama'        => 'required|string|max:255',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('tiket', 'public');
        }

        Tiket::create($data);

        return redirect()->route('tiket.index')->with('sukses', 'Tiket berhasil ditambahkan');
    }

    public function edit(Tiket $tiket)
    {
        $kategoris = Kategori::all();

        return view('tiket.edit', ['tiket' => $tiket, 'kategoris' => $kategoris]);
    }

    public function update(Request $request, Tiket $tiket)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama'        => 'required|string|max:255',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($tiket->gambar) {
                Storage::disk('public')->delete($tiket->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('tiket', 'public');
        }

        $tiket->update($data);

        return redirect()->route('tiket.index')->with('sukses', 'Tiket berhasil diubah');
    }

    public function destroy(Tiket $tiket)
    {
        if ($tiket->gambar) {
            Storage::disk('public')->delete($tiket->gambar);
        }
        $tiket->delete();

        return redirect()->route('tiket.index')->with('sukses', 'Tiket berhasil dihapus');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LokasiBarang;
use App\Models\PerolehanBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /* =====================================================
     | INDEX
     | ADMIN = SEMUA BARANG
     | STAF  = BARANG DI RUANGANNYA
     ===================================================== */
    public function index()
    {
        $query = Barang::with(['lokasi', 'perolehan'])->latest();

        if (Auth::user()->role === 'staf') {
            $query->where('lokasi_barang_id', Auth::user()->lokasi_barang_id);
        }

        $barang = $query->get();

        return view('admin.barang.index', compact('barang'));
    }

    /* ===================================================== */
    public function create()
    {
        $perolehan = PerolehanBarang::orderBy('nama')->get();

        // admin bisa pilih lokasi, staf tidak
        $lokasi = Auth::user()->role === 'admin'
            ? LokasiBarang::orderBy('nama')->get()
            : collect(); // ⬅️ PENTING biar foreach tidak error

        return view('admin.barang.create', compact('lokasi', 'perolehan'));
    }

    /* ===================================================== */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang',
            'nama' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'lokasi_barang_id' => 'nullable|exists:lokasi_barang,id',
            'perolehan_barang_id' => 'nullable|exists:perolehan_barang,id',
            'harga' => 'required|numeric|min:0',
            'tahun_perolehan' => 'required|integer|min:1900|max:' . date('Y'),
            'kondisi' => 'required|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        // STAF otomatis pakai ruangannya
        if (Auth::user()->role === 'staf') {
            $data['lokasi_barang_id'] = Auth::user()->lokasi_barang_id;
        }

        // UPLOAD GAMBAR
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    /* ===================================================== */
    public function show($id)
    {
        $barang = Barang::with(['lokasi', 'perolehan'])->findOrFail($id);

        abort_unless($barang->isMilikStaf(), 403);

        return view('admin.barang.show', compact('barang'));
    }

    /* ===================================================== */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        abort_unless($barang->isMilikStaf(), 403);

        $perolehan = PerolehanBarang::orderBy('nama')->get();
        $lokasi = Auth::user()->role === 'admin'
            ? LokasiBarang::orderBy('nama')->get()
            : collect(); // ⬅️ penting

        return view('admin.barang.edit', compact('barang', 'lokasi', 'perolehan'));
    }

    /* ===================================================== */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        abort_unless($barang->isMilikStaf(), 403);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'lokasi_barang_id' => 'nullable|exists:lokasi_barang,id',
            'perolehan_barang_id' => 'nullable|exists:perolehan_barang,id',
            'harga' => 'required|numeric|min:0',
            'tahun_perolehan' => 'required|integer|min:1900|max:' . date('Y'),
            'kondisi' => 'required|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        // STAF tidak boleh ubah lokasi
        if (Auth::user()->role === 'staf') {
            unset($data['lokasi_barang_id']);
        }

        // GANTI GAMBAR
        if ($request->hasFile('gambar')) {

            if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
                Storage::disk('public')->delete($barang->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui');
    }

    /* ===================================================== */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        abort_unless($barang->isMilikStaf(), 403);

        if ($barang->gambar && Storage::disk('public')->exists($barang->gambar)) {
            Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}

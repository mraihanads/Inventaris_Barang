@extends('admin.layout.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">➕ Tambah Barang</h2>

    {{-- Alert jika ada error --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('barang.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf

        {{-- KODE --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Kode Barang</label>
            <input type="text" name="kode_barang"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                   required>
        </div>

        {{-- NAMA --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Nama Barang</label>
            <input type="text" name="nama"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                   required>
        </div>

        {{-- TAHUN --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Tahun Perolehan</label>
            <input type="number" name="tahun_perolehan"
                   min="1900" max="{{ date('Y') }}" value="{{ date('Y') }}"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                   required>
        </div>

        {{-- HARGA --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Harga</label>
            <input type="number" name="harga"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                   required>
        </div>

        {{-- KONDISI --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Kondisi</label>
            <select name="kondisi"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    required>
                <option value="">-- Pilih Kondisi --</option>
                <option value="Baik">Baik</option>
                <option value="Kurang Baik">Kurang Baik</option>
                <option value="Rusak Berat">Rusak Berat</option>
            </select>
        </div>

        {{-- LOKASI --}}
        @if(auth()->user()->role === 'admin')
            <div>
                <label class="block text-gray-600 font-medium mb-1">Lokasi Barang</label>
                <select name="lokasi_barang_id"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($lokasi as $l)
                        <option value="{{ $l->id }}">{{ $l->nama }}</option>
                    @endforeach
                </select>
            </div>
        @else
            {{-- STAF: lokasi otomatis --}}
            <input type="hidden"
                   name="lokasi_barang_id"
                   value="{{ auth()->user()->lokasi_barang_id }}">
        @endif

        {{-- PEROLEHAN --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Perolehan Barang</label>
            <select name="perolehan_barang_id"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Pilih Perolehan --</option>
                @foreach($perolehan as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- GAMBAR --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Gambar Barang</label>
            <input type="file" name="gambar"
                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <small class="text-gray-400">Format: jpg, jpeg, png (opsional)</small>
        </div>

        {{-- CATATAN --}}
        <div>
            <label class="block text-gray-600 font-medium mb-1">Catatan</label>
            <textarea name="catatan" rows="3"
                      class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        </div>

        {{-- BUTTON --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('barang.index') }}"
               class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-black font-semibold rounded-md">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

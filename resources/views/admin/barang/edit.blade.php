@extends('admin.layout.main')
@section('page_heading','Edit Barang')

@section('content')
<div class="max-w-2xl">

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.update',$barang->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow">

        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-4">

            <div>
                <label>Kode Barang</label>
                <input type="text" name="kode_barang"
                       value="{{ old('kode_barang',$barang->kode_barang) }}"
                       class="w-full border rounded px-3 py-2"
                       {{ auth()->user()->role === 'staf' ? 'readonly' : '' }}>
            </div>

            <div>
                <label>Nama Barang</label>
                <input type="text" name="nama"
                       value="{{ old('nama',$barang->nama) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            {{-- GAMBAR --}}
            <div class="md:col-span-2">
                <label>Gambar Barang</label>

                @if($barang->gambar)
                    <img src="{{ asset('storage/'.$barang->gambar) }}"
                         class="w-32 h-32 object-cover rounded mb-2">
                @endif

                <input type="file" name="gambar"
                       class="w-full border rounded px-3 py-2">
                <small class="text-gray-500">Kosongkan jika tidak ingin mengganti</small>
            </div>

            <div>
                <label>Tahun Perolehan</label>
                <input type="number" name="tahun_perolehan"
                       value="{{ old('tahun_perolehan',$barang->tahun_perolehan) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label>Harga</label>
                <input type="number" name="harga"
                       value="{{ old('harga',$barang->harga) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            {{-- LOKASI --}}
            @if(auth()->user()->role === 'admin')
                <div>
                    <label>Lokasi</label>
                    <select name="lokasi_barang_id"
                            class="w-full border rounded px-3 py-2">
                        @foreach($lokasi as $l)
                            <option value="{{ $l->id }}"
                                {{ old('lokasi_barang_id',$barang->lokasi_barang_id)==$l->id?'selected':'' }}>
                                {{ $l->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" name="lokasi_barang_id"
                       value="{{ auth()->user()->lokasi_barang_id }}">
            @endif

            <div>
                <label>Perolehan</label>
                <select name="perolehan_barang_id"
                        class="w-full border rounded px-3 py-2">
                    @foreach($perolehan as $p)
                        <option value="{{ $p->id }}"
                            {{ old('perolehan_barang_id',$barang->perolehan_barang_id)==$p->id?'selected':'' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label>Kondisi</label>
                <select name="kondisi" class="w-full border rounded px-3 py-2">
                    <option value="Baik" {{ $barang->kondisi=='Baik'?'selected':'' }}>Baik</option>
                    <option value="Kurang Baik" {{ $barang->kondisi=='Kurang Baik'?'selected':'' }}>Kurang Baik</option>
                    <option value="Rusak Berat" {{ $barang->kondisi=='Rusak Berat'?'selected':'' }}>Rusak Berat</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label>Catatan</label>
                <textarea name="catatan" rows="3"
                          class="w-full border rounded px-3 py-2">{{ old('catatan',$barang->catatan) }}</textarea>
            </div>

        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('barang.index') }}" class="bg-gray-400 px-4 py-2 rounded">Batal</a>
            <button class="bg-yellow-500 px-4 py-2 rounded">Update</button>
        </div>
    </form>
</div>
@endsection

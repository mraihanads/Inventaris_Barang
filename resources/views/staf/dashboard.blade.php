@extends('admin.layout.main')

@section('page_heading','Dashboard Staf')

@section('content')
<div class="space-y-8 fade-in">

    {{-- Welcome Card --}}
    <div class="bg-gradient-to-r from-indigo-600 to-blue-500 text-black rounded-2xl p-8 shadow-lg">
        <h1 class="text-3xl font-bold mb-2">
            Selamat Datang, {{ Auth::user()->name }}
        </h1>
    </div>

    {{-- Info Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Ruangan --}}
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                    <i class="fas fa-building text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Ruangan Anda</p>
                    <h3 class="text-xl font-bold text-gray-900">
                        {{ Auth::user()->lokasiBarang->nama ?? '-' }}
                    </h3>
                </div>
            </div>
        </div>

        {{-- Total Barang --}}
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-box text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Barang</p>
                    <h3 class="text-2xl font-bold text-gray-900">
                        {{ \App\Models\Barang::where('lokasi_barang_id', Auth::user()->lokasi_barang_id)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        {{-- Role --}}
        <div class="bg-white rounded-2xl shadow p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 flex items-center justify-center rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-user-shield text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Role</p>
                    <h3 class="text-xl font-bold text-gray-900 uppercase">
                        {{ Auth::user()->role }}
                    </h3>
                </div>
            </div>
        </div>

{{-- Animasi --}}
<style>
.fade-in {
    animation: fadeInUp 0.8s ease-in-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection

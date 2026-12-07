@extends('admin.layout.main')
@section('page_heading','Dashboard')

@section('content')
<div class="space-y-10 fade-in bg-white min-h-screen p-6">

    {{-- HEADER --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-8">
        <h1 class="text-4xl font-bold text-gray-900">
            @if(auth()->user()->role === 'admin')
                Selamat Datang Di Inventaris PNL
            @else
                Dashboard Staf – Ruangan {{ auth()->user()->lokasiBarang->nama ?? '-' }}
            @endif
        </h1>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

        {{-- TOTAL BARANG --}}
        <div class="card-clean group">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Barang</p>
                    <h2 class="text-4xl font-bold text-gray-900 mt-2">
                        @if(auth()->user()->role === 'admin')
                            {{ \App\Models\Barang::count() }}
                        @else
                            {{ \App\Models\Barang::where('lokasi_barang_id', auth()->user()->lokasi_barang_id)->count() }}
                        @endif
                    </h2>
                </div>
                <div class="icon-circle group-hover:bg-gray-100">
                    <i class="fas fa-box text-gray-700 text-2xl"></i>
                </div>
            </div>
        </div>

        {{-- KHUSUS ADMIN --}}
        @if(auth()->user()->role === 'admin')

            {{-- TOTAL LOKASI --}}
            <div class="card-clean group">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Lokasi</p>
                        <h2 class="text-4xl font-bold text-gray-900 mt-2">
                            {{ \App\Models\LokasiBarang::count() }}
                        </h2>
                    </div>
                    <div class="icon-circle group-hover:bg-gray-100">
                        <i class="fas fa-building text-gray-700 text-2xl"></i>
                    </div>
                </div>
            </div>

            {{-- TOTAL PEROLEHAN --}}
            <div class="card-clean group">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Perolehan</p>
                        <h2 class="text-4xl font-bold text-gray-900 mt-2">
                            {{ \App\Models\PerolehanBarang::count() }}
                        </h2>
                    </div>
                    <div class="icon-circle group-hover:bg-gray-100">
                        <i class="fas fa-file-alt text-gray-700 text-2xl"></i>
                    </div>
                </div>
            </div>

        @endif

    </div>

</div>

{{-- CSS TIDAK DIUBAH --}}
<style>
    .card-clean {
        @apply bg-white border border-gray-100 rounded-3xl p-8 shadow-lg transition-all duration-500 ease-in-out;
        transform: translate(0);
    }

    .card-clean:hover {
        @apply shadow-2xl;
        transform: translateY(-5px) scale(1.01);
    }

    .icon-circle {
        @apply p-5 rounded-full flex items-center justify-center bg-gray-50 transition-all duration-300;
        color: #3b82f6;
    }

    .group:hover .icon-circle {
        @apply bg-blue-500/10;
    }

    .group:hover .icon-circle i {
        @apply text-blue-600;
    }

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

<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LokasiBarang;
use App\Models\PerolehanBarang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ================= ADMIN =================
        if ($user->role === 'admin') {
            return view('admin.dashboard', [
                'totalBarang'     => Barang::count(),
                'totalLokasi'     => LokasiBarang::count(),
                'totalPerolehan'  => PerolehanBarang::count(),
            ]);
        }

        // ================= STAF =================
        return view('staf.dashboard', [
            'totalBarang' => Barang::where('lokasi_barang_id', $user->lokasi_barang_id)->count(),
            'namaLokasi'  => $user->lokasiBarang->nama ?? '-',
        ]);
    }
}

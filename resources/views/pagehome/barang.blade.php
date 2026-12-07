@extends('layouts.app')
@section('title', 'Data Barang - ' . $lokasi->nama)

@section('content')
<style>
    html, body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        background: #f8fafc;
        font-family: 'Poppins', sans-serif;
    }

    .header-bg {
        position: relative;
        width: 100vw;
        height: 30vh;
        background: url('{{ asset('images/bg-inventaris.jpg') }}') center / cover no-repeat fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
    }

    .header-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.65);
    }

    .header-bg h1 {
        position: relative;
        z-index: 1;
        font-size: clamp(1.5rem, 4vw, 3rem);
        font-weight: 800;
        letter-spacing: 3px;
        text-align: center;
    }

    .barang-section {
        background: linear-gradient(to bottom, #f9fafb, #eef2ff);
        padding: 4rem 0 6rem;
    }

    .barang-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        width: 90%;
        max-width: 1100px;
        margin: auto;
    }

    .barang-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        border-top: 6px solid #3b82f6;
        cursor: pointer;
        transition: 0.3s ease;
        position: relative;
    }

    .barang-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .barang-card::after {
        content: "Klik untuk lihat gambar";
        position: absolute;
        bottom: 12px;
        right: 18px;
        font-size: 0.75rem;
        color: #3b82f6;
        font-weight: 600;
        opacity: 0.8;
    }

    .barang-card h2 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #1e3a8a;
        border-bottom: 3px solid #60a5fa;
        display: inline-block;
        margin-bottom: 0.6rem;
    }

    .barang-card p {
        font-size: 0.95rem;
        color: #1f2937;
        margin: 0.35rem 0;
    }

    /* ===== MODAL IMAGE ===== */
    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.85);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .modal.show {
        display: flex;
    }

    .modal img {
        max-width: 90%;
        max-height: 85%;
        border-radius: 16px;
        background: white;
        padding: 1rem;
    }

    /* ===== ALERT MODERN ===== */
    .custom-alert {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 10000;
    }

    .custom-alert.show {
        display: flex;
    }

    .alert-box {
        background: white;
        padding: 2rem 2.5rem;
        border-radius: 20px;
        width: 90%;
        max-width: 360px;
        text-align: center;
        box-shadow: 0 25px 60px rgba(0,0,0,0.25);
        animation: pop 0.35s ease;
    }

    .alert-icon {
        width: 70px;
        height: 70px;
        margin: auto;
        border-radius: 50%;
        background: #fee2e2;
        color: #dc2626;
        font-size: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .alert-box h3 {
        font-size: 1.3rem;
        font-weight: 800;
        margin-bottom: 0.4rem;
    }

    .alert-box p {
        color: #6b7280;
        font-size: 0.95rem;
    }

    .alert-btn {
        margin-top: 1.6rem;
        background: #3b82f6;
        color: white;
        border: none;
        padding: 10px 26px;
        border-radius: 9999px;
        font-weight: 600;
        cursor: pointer;
    }

    @keyframes pop {
        from { transform: scale(0.85); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .btn-kembali {
        margin-top: 2rem;
        display: inline-block;
        padding: 12px 28px;
        background: #3b82f6;
        color: white;
        font-weight: 600;
        border-radius: 9999px;
        text-decoration: none;
    }

    .btn-kembali:hover {
        background: #2563eb;
    }
</style>

<!-- ===== HEADER ===== -->
<div class="header-bg">
    <h1>BARANG DI RUANGAN {{ strtoupper($lokasi->nama) }}</h1>
</div>

<!-- ===== SECTION ===== -->
<section class="barang-section">
    <div class="barang-grid">
        @forelse($lokasi->barang as $b)
            <div class="barang-card"
                onclick="handleClick('{{ $b->gambar ? asset('storage/'.$b->gambar) : '' }}')">
                <h2>{{ $b->nama }}</h2>
                <p><strong>Kode:</strong> {{ $b->kode_barang }}</p>
                <p><strong>Harga:</strong> Rp{{ number_format($b->harga,0,',','.') }}</p>
                <p><strong>Tahun:</strong> {{ $b->tahun_perolehan }}</p>
                <p><strong>Kondisi:</strong> {{ $b->kondisi }}</p>
                <p><strong>Perolehan:</strong> {{ $b->perolehan->nama ?? '-' }}</p>
                <p><strong>Catatan:</strong> {{ $b->catatan ?? '-' }}</p>
            </div>
        @empty
            <div class="empty-state">
                <h2>Tidak ada barang</h2>
            </div>
        @endforelse
    </div>

    <div class="text-center">
        <a href="{{ route('ruangan.public') }}" class="btn-kembali">
            ← Kembali ke Daftar Ruangan
        </a>
    </div>
</section>

<!-- ===== MODAL IMAGE ===== -->
<div class="modal" id="imageModal" onclick="closeModal()">
    <img id="modalImage">
</div>

<!-- ===== ALERT ===== -->
<div class="custom-alert" id="customAlert">
    <div class="alert-box">
        <div class="alert-icon">⚠️</div>
        <h3>Gambar Tidak Tersedia</h3>
        <p>Barang ini belum memiliki gambar.</p>
        <button class="alert-btn" onclick="closeAlert()">OK</button>
    </div>
</div>

<script>
    function handleClick(src) {
        if (!src) {
            document.getElementById('customAlert').classList.add('show');
            return;
        }
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('imageModal').classList.remove('show');
    }

    function closeAlert() {
        document.getElementById('customAlert').classList.remove('show');
    }
</script>
@endsection

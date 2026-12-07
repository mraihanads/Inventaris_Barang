@extends('layouts.app')
@section('title', 'Web Inventaris PNL')

@section('content')
<style>
    html, body {
        margin: 0;
        padding: 0;
        overflow: hidden;
        height: 100%;
        width: 100%;
        font-family: 'Poppins', sans-serif;
    }

    /* ===== HERO ===== */
    .hero {
        position: fixed;
        inset: 0;
        background: url('{{ asset('images/bg-inventaris.jpg') }}') center / cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            rgba(0,0,0,0.75),
            rgba(0,0,0,0.85)
        );
        z-index: 1;
    }

    .content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        padding: 0 24px;
        text-align: center;
    }

    /* ===== TITLE ===== */
    #welcome-text {
        font-size: clamp(2.4rem, 5vw, 4.8rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: 3px;
        text-shadow: 0 6px 30px rgba(0,0,0,0.9);
        margin-bottom: 1.5rem;
    }

    .subtitle {
        font-size: clamp(1rem, 2vw, 1.2rem);
        color: #e5e7eb;
        max-width: 720px;
        margin: 0 auto 3rem;
        line-height: 1.6;
    }

    /* ===== WORD ANIMATION ===== */
    .word {
        display: inline-block;
        margin-right: 0.8rem;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.8s ease forwards;
    }

    @keyframes fadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ===== BUTTONS ===== */
    .buttons {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease;
    }

    .buttons.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 10px;
        padding: 14px 30px;
        border-radius: 9999px;
        font-size: 1.05rem;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        text-decoration: none;
    }

    .btn-primary {
        background: #38bdf8;
        color: #111827;
    }

    .btn-primary:hover {
        background: #0ea5e9;
        transform: translateY(-3px);
    }

    .btn-login {
        background: #4f46e5;
        color: #fff;
    }

    .btn-login:hover {
        background: #4338ca;
        transform: translateY(-3px);
    }

    @media (max-width: 768px) {
        .btn {
            width: 90%;
            justify-content: center;
        }
    }
</style>

<section class="hero">
    <div class="content">

        {{-- TITLE --}}
        <h1 id="welcome-text"></h1>

        {{-- BUTTONS --}}
        <div id="action-buttons" class="buttons">

            <a href="{{ route('ruangan.public') }}" class="btn btn-primary">
                <i class="fa-solid fa-box-open"></i>
                Lihat Data Barang
            </a>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-login">
                    <i class="fa-solid fa-gauge"></i>
                    Masuk Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Login Admin / Staf
                </a>
            @endauth

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const text = "SELAMAT DATANG DI WEB INVENTARIS PNL";
    const container = document.getElementById('welcome-text');
    const buttons = document.getElementById('action-buttons');

    const words = text.split(" ");
    words.forEach((word, i) => {
        const span = document.createElement('span');
        span.textContent = word;
        span.classList.add('word');
        span.style.animationDelay = `${i * 0.15}s`;
        container.appendChild(span);
    });

    setTimeout(() => {
        buttons.classList.add('visible');
    }, words.length * 150 + 500);
});
</script>
@endsection

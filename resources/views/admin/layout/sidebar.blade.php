<ul class="space-y-2">

    {{-- DASHBOARD --}}
    <li>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </li>

    {{-- BARANG (ADMIN & STAF) --}}
    <li>
        <a href="{{ route('barang.index') }}">Data Barang</a>
    </li>

    {{-- KHUSUS ADMIN --}}
    @if(auth()->user()->role === 'admin')

        <li>
            <a href="{{ route('lokasi.index') }}">Data Ruangan</a>
        </li>

        <li>
            <a href="{{ route('perolehan.index') }}">Data Perolehan</a>
        </li>

        <li>
            <a href="{{ route('pengguna.index') }}">Data Pengguna</a>
        </li>

    @endif

    {{-- PROFIL --}}
    <li>
        <a href="{{ route('profile.edit') }}">Profil</a>
    </li>

</ul>

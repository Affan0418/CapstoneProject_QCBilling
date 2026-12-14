<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'QC Billco')</title>
    {{-- AREA FRONTEND: Tambahkan CSS / Tailwind / Bootstrap di sini --}}
</head>
<body>
    {{-- SIDEBAR UTAMA (Menu dibatasi sesuai role) --}}
    <aside>
        <h3>QC Billco</h3>
        <p>
            <strong>{{ auth()->user()->name }}</strong><br>
            <small>
                Role: {{ auth()->user()->role }}
                @if(auth()->user()->branch) | {{ auth()->user()->branch->name }} @endif
                @if(auth()->user()->agency) | {{ auth()->user()->agency->name }} @endif
            </small>
        </p>

        <nav>
            <ul>
                {{-- Menu untuk semua role --}}
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>

                {{-- Menu khusus Region --}}
                @if(auth()->user()->isRegion())
                    <li><a href="#">Monitoring Agency</a></li>
                    <li><a href="#">Laporan</a></li>
                @endif

                {{-- Menu khusus Admin Branch --}}
                @if(auth()->user()->isBranch())
                    <li><a href="#">Data Pelanggan</a></li>
                    <li><a href="#">Import Excel</a></li>
                    <li><a href="#">Data Sales</a></li>
                @endif

                {{-- Menu khusus Agency (SPV) --}}
                @if(auth()->user()->isAgency())
                    <li><a href="#">Daftar Pelanggan</a></li>
                    <li><a href="#">Form QC</a></li>
                @endif
            </ul>
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <hr>

    {{-- KONTEN UTAMA --}}
    <main>
        @yield('content')
    </main>
</body>
</html>
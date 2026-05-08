<x-app-layout>

<div style="display:flex; min-height:100vh;">

    <!-- SIDEBAR -->
    <div style="width:230px; background:#1e293b; color:white; padding:20px;">

        <h2 style="font-size:24px; margin-bottom:30px;">
            GIS Lansia
        </h2>

        <p>
            <a href="/dashboard" style="color:white; text-decoration:none;">
                🏠 Dashboard
            </a>
        </p>
        <br>

        <p>
            <a href="/lansia" style="color:white; text-decoration:none;">
                👴 Data Lansia
            </a>
        </p>
        <br>

        <p>
            <a href="/map" style="color:white; text-decoration:none;">
                🗺️ Peta GIS
            </a>
        </p>
        <br>

        @if(auth()->user()->role == 'admin')

        <p>
            <a href="/users" style="color:white; text-decoration:none;">
                👥 Data User
            </a>
        </p>
        <br>

        <p>
            <a href="/role" style="color:white; text-decoration:none;">
                🔐 Peran & Izin
            </a>
        </p>
        <br>

        @endif

        <p>
            <a href="/profile" style="color:white; text-decoration:none;">
                👤 Profile
            </a>
        </p>

        <br><br>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button style="
                background:red;
                color:white;
                border:none;
                padding:10px 15px;
                border-radius:8px;
                cursor:pointer;">

                Logout

            </button>

        </form>

    </div>



    <!-- CONTENT -->
    <div style="flex:1; padding:30px; background:#f8fafc;">

        <h1 style="font-size:30px; font-weight:bold;">
            Dashboard GIS Lansia ({{ auth()->user()->role }})
        </h1>

        <br>

        <!-- CARD -->
        <div style="
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;">

            <div style="
                background:#22c55e;
                color:white;
                padding:25px;
                border-radius:15px;">

                <h3>Total Lansia</h3>

                <h1 style="font-size:40px;">
                    {{ $totalLansia }}
                </h1>

            </div>

            <div style="
                background:#3b82f6;
                color:white;
                padding:25px;
                border-radius:15px;">

                <h3>Total User</h3>

                <h1 style="font-size:40px;">
                    {{ $totalUser }}
                </h1>

            </div>

            <div style="
                background:#ef4444;
                color:white;
                padding:25px;
                border-radius:15px;">

                <h3>Status Sistem</h3>

                <h1 style="font-size:35px;">
                    Aktif
                </h1>

            </div>

        </div>

        <br><br>

        <!-- MAP -->
        <h2 style="font-size:24px;">
            Peta Persebaran Lansia
        </h2>

        <br>

        <iframe
            src="/map"
            width="100%"
            height="550"
            style="border:none; border-radius:15px;">
        </iframe>

        <br><br>


        <!-- TABEL DATA LANSIA -->
        <div style="
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);">

            <h2 style="
                font-size:24px;
                margin-bottom:20px;">

                Data Lansia Terbaru

            </h2>

            <table style="
                width:100%;
                border-collapse:collapse;">

                <thead>

                    <tr style="background:#e2e8f0;">

                        <th style="padding:12px; border:1px solid #cbd5e1;">
                            Nama Lansia
                        </th>

                        <th style="padding:12px; border:1px solid #cbd5e1;">
                            Tanggal Pendataan
                        </th>

                        <th style="padding:12px; border:1px solid #cbd5e1;">
                            Pendata
                        </th>

                        <th style="padding:12px; border:1px solid #cbd5e1;">
                            Status
                        </th>

                        <th style="padding:12px; border:1px solid #cbd5e1;">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($lansias as $lansia)

                    <tr>

                        <td style="padding:12px; border:1px solid #cbd5e1;">
                            {{ $lansia->nama }}
                        </td>

                        <td style="padding:12px; border:1px solid #cbd5e1;">
                            {{ $lansia->created_at->format('d-m-Y') }}
                        </td>

                        <td style="padding:12px; border:1px solid #cbd5e1;">
                            {{ auth()->user()->name }}
                        </td>

                        <td style="padding:12px; border:1px solid #cbd5e1;">

                            <span style="
                                background:#22c55e;
                                color:white;
                                padding:5px 10px;
                                border-radius:8px;">

                                Konfirmasi

                            </span>

                        </td>

                        <td style="padding:12px; border:1px solid #cbd5e1;">

                            <a href="/lansia"
                               style="
                               background:#3b82f6;
                               color:white;
                               padding:7px 12px;
                               border-radius:8px;
                               text-decoration:none;">

                               Detail

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            style="
                            text-align:center;
                            padding:20px;">

                            Data lansia belum tersedia

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>
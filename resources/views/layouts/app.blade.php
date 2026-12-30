<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - SIM-SD</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/icon-sim-sd.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/main-style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>
<body>

    <script>
        if (localStorage.getItem('menu') === 'closed') {
            document.body.classList.add('menu-tutup');
        }
    </script>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('img/icon-sim-sd.svg') }}" alt="Logo SIM-SD" width="44" height="44">
            <span>SIM-SD</span>
        </div>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="menu-item {{ request()->routeIs('dashboard') ? 'aktif' : '' }}">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11l9-8 9 8"/>
                    <path d="M5 10v10h14V10"/>
                </svg>
                <span>Dashboard</span>
            </a>

            @if (in_array(auth()->user()->role, ['admin', 'teacher']))
            <div class="menu-label">Data Sekolah</div>
                <a href="{{ route('students.index') }}" class="menu-item {{ request()->routeIs('students.*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                    </svg>
                    <span>Siswa</span>
                </a>

                <a href="{{ route('teachers.index') }}" class="menu-item {{ request()->routeIs('teachers.*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9l10-5 10 5-10 5z"/>
                        <path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>
                    </svg>
                    <span>Guru</span>
                </a>

                <a href="{{ route('classes.index') }}" class="menu-item {{ request()->routeIs('classes.*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18"/>
                        <path d="M5 21V7l7-4 7 4v14"/>
                        <path d="M10 21v-6h4v6"/>
                    </svg>
                    <span>Kelas</span>
                </a>

                <a href="{{ route('subjects.index') }}" class="menu-item {{ request()->routeIs('subjects.*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/>
                        <path d="M4 21V5"/>
                    </svg>
                    <span>Mata Pelajaran</span>
                </a>

                <a href="{{ route('schedules.index') }}" class="menu-item {{ request()->routeIs('schedules.*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M3 10h18M8 3v4M16 3v4"/>
                    </svg>
                    <span>Jadwal</span>
                </a>
            @endif
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="sidebar-keluar">
            @csrf
            <button type="submit" class="menu-item" title="Keluar">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </aside>

    <div class="konten-utama">
        <header class="topbar">
        <button type="button" id="menu-button" class="ikon-tombol tombol-menu" title="Buka atau tutup menu" aria-label="Buka atau tutup menu">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div class="topbar-judul">Sistem Manajemen Sekolah</div>
            <div class="info-pengguna">
                <span>{{ auth()->user()->name }}</span>
                <span class="label-peran">{{ ['admin' => 'Admin', 'teacher' => 'Guru', 'student' => 'Siswa'][auth()->user()->role] }}</span>
            </div>
            <a href="{{ route('profile.edit') }}" class="ikon-tombol" title="Profil Saya">
                @if (auth()->user()->photo)
                    <img src="{{ asset('uploads/profil/' . auth()->user()->photo) }}" alt="Foto profil" class="foto-kecil">
                @else
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                    </svg>
                @endif
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="ikon-tombol" title="Keluar">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <path d="M16 17l5-5-5-5"/>
                        <path d="M21 12H9"/>
                    </svg>
                </button>
            </form>
        </header>

        <main class="isi-halaman">
            @php
                $daftarModul = [
                    'students' => 'Siswa',
                    'teachers' => 'Guru',
                    'classes' => 'Kelas',
                    'subjects' => 'Mata Pelajaran',
                    'schedules' => 'Jadwal Pelajaran',
                ];
                [$modul, $aksi] = array_pad(explode('.', request()->route()->getName()), 2, null);
            @endphp

            <div class="bilah-jejak">
            <nav class="breadcrumb" aria-label="Jejak halaman">
                <a href="{{ route('dashboard') }}">Dashboard</a>

                @if ($modul === 'profile')
                    <span>/</span>
                    <span>Profil Saya</span>
                @elseif (isset($daftarModul[$modul]))
                    <span>/</span>
                    @if ($aksi === 'index')
                        <span>{{ $daftarModul[$modul] }}</span>
                    @else
                        <a href="{{ route($modul . '.index') }}">{{ $daftarModul[$modul] }}</a>
                        <span>/</span>
                        <span>{{ $aksi === 'create' ? 'Tambah' : 'Ubah' }}</span>
                    @endif
                @endif
            </nav>
                <div class="waktu" id="clock"></div>
            </div>
            @yield('content')
        </main>
    </div>
        <dialog id="confirm-dialog" class="dialog-hapus">
        <h2>Konfirmasi Hapus</h2>
        <p id="confirm-text"></p>
        <div class="dialog-tombol">
            <button type="button" id="confirm-cancel" class="tombol-batal" autofocus>Batal</button>
            <button type="button" id="confirm-yes" class="tombol-hapus">Ya, hapus</button>
        </div>
    </dialog>
    <script src="{{ asset('js/password.js') }}"></script>
    <script src="{{ asset('js/clock.js') }}"></script>
    <script src="{{ asset('js/confirm.js') }}"></script>
    <script src="{{ asset('js/menu.js') }}"></script>
</body>
</html>
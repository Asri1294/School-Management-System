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
            document.body.classList.add('menu-closed');
        }
    </script>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('img/icon-sim-sd.svg') }}" alt="Logo SIM-SD" width="44" height="44">
            <span>SIM-SD</span>
        </div>

        <nav>
            <a href="{{ route('dashboard') }}"
               class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11l9-8 9 8"/>
                    <path d="M5 10v10h14V10"/>
                </svg>
                <span>Dashboard</span>
            </a>

            @if (in_array(auth()->user()->role, ['admin', 'teacher']))
            <div class="menu-label">Data Sekolah</div>
                <a href="{{ route('students.index') }}" class="menu-item {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                    </svg>
                    <span>Siswa</span>
                </a>

                <a href="{{ route('teachers.index') }}" class="menu-item {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9l10-5 10 5-10 5z"/>
                        <path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>
                    </svg>
                    <span>Guru</span>
                </a>

                <a href="{{ route('classes.index') }}" class="menu-item {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18"/>
                        <path d="M5 21V7l7-4 7 4v14"/>
                        <path d="M10 21v-6h4v6"/>
                    </svg>
                    <span>Kelas</span>
                </a>

                <a href="{{ route('subjects.index') }}" class="menu-item {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/>
                        <path d="M4 21V5"/>
                    </svg>
                    <span>Mata Pelajaran</span>
                </a>

                <a href="{{ route('schedules.index') }}" class="menu-item {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M3 10h18M8 3v4M16 3v4"/>
                    </svg>
                    <span>Jadwal</span>
                </a>
            @endif
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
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

    <div class="main-content">
        <header class="topbar">
        <button type="button" id="menu-button" class="header-button menu-toggle" title="Buka atau tutup menu" aria-label="Buka atau tutup menu">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div class="topbar-title">Sistem Manajemen Sekolah</div>
            <div class="user-info">
                <span>{{ auth()->user()->name }}</span>
                <span class="role-label">{{ ['admin' => 'Admin', 'teacher' => 'Guru', 'student' => 'Siswa'][auth()->user()->role] }}</span>
            </div>
            <a href="{{ route('profile.edit') }}" class="header-button" title="Profil Saya">
                @if (auth()->user()->photo)
                    <img src="{{ asset('uploads/profiles/' . auth()->user()->photo) }}" alt="Foto profil" class="photo-small">
                @else
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                    </svg>
                @endif
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="header-button" title="Keluar">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <path d="M16 17l5-5-5-5"/>
                        <path d="M21 12H9"/>
                    </svg>
                </button>
            </form>
        </header>

        <main class="page-content">
            @php
                $modules = [
                    'students' => 'Siswa',
                    'teachers' => 'Guru',
                    'classes' => 'Kelas',
                    'subjects' => 'Mata Pelajaran',
                    'schedules' => 'Jadwal Pelajaran',
                ];
                [$module, $action] = array_pad(explode('.', request()->route()->getName()), 2, null);
            @endphp

            <div class="breadcrumb-bar">
            <nav class="breadcrumb" aria-label="Jejak halaman">
                <a href="{{ route('dashboard') }}">Dashboard</a>

                @if ($module === 'profile')
                    <span>/</span>
                    <span>Profil Saya</span>
                @elseif (isset($modules[$module]))
                    <span>/</span>
                    @if ($action === 'index')
                        <span>{{ $modules[$module] }}</span>
                    @else
                        <a href="{{ route($module . '.index') }}">{{ $modules[$module] }}</a>
                        <span>/</span>
                        <span>{{ $action === 'create' ? 'Tambah' : 'Ubah' }}</span>
                    @endif
                @endif
            </nav>
                <div class="clock" id="clock"></div>
            </div>
            @yield('content')
        </main>
    </div>
        <dialog id="confirm-dialog" class="delete-dialog">
        <h2>Konfirmasi Hapus</h2>
        <p id="confirm-text"></p>
        <div class="dialog-actions">
            <button type="button" id="confirm-cancel" class="button-cancel" autofocus>Batal</button>
            <button type="button" id="confirm-yes" class="button-delete">Ya, hapus</button>
        </div>
    </dialog>
    <script src="{{ asset('js/password.js') }}"></script>
    <script src="{{ asset('js/clock.js') }}"></script>
    <script src="{{ asset('js/confirm.js') }}"></script>
    <script src="{{ asset('js/menu.js') }}"></script>
    <script src="{{ asset('js/live-search.js') }}"></script>
</body>
</html>
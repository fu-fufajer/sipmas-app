<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('images/sipmas-logo.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
    <title>SIPMas</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
        }

        .navbar {
            transition: background-color 0.3s ease;
        }

        .navbar.scrolled {
            background-color: rgba(0, 0, 0, 0.5) !important;
            backdrop-filter: blur(10px);
        }

        .breadcrumb .breadcrumb-item a {
            color: #ffffffc4 !important;
            text-decoration: none !important;
        }

        .breadcrumb .breadcrumb-item a:hover {
            color: #ffffff !important;
        }

        .breadcrumb .breadcrumb-item.active {
            color: #ffffff !important;
            font-weight: 500 !important;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "/";
            color: #ffffffc4 !important;
        }

        html,
        body {
            overflow-x: hidden;
        }
    </style>

    @stack('styles')

</head>

<body>
    @if (Auth::check() && Auth::user()->role == 'admin')
        <div class="d-flex">
            <aside class="d-flex flex-column bg-dark text-white"
                style="width:300px; height:100vh; padding:20px; flex-shrink:0;">
                <a href="#" class="mx-auto my-2">
                    <img src="{{ asset('images/sipmas-logo-2.png') }}" alt="SIPMas Logo">
                </a>
                <hr>
                <div class="d-flex flex-column gap-4 mt-2">
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-home {{ request()->routeIs('admin.dashboard') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('admin.dashboard') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('admin.dashboard') }}" style="font-size: 16px;">Dasbor</a>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-report {{ request()->routeIs('admin.reports.*') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('admin.reports.*') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('admin.reports.index') }}" style="font-size: 16px;">Laporan</a>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-user-square-rounded {{ request()->routeIs('admin.users.*') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('admin.users.*') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('admin.users.index') }}" style="font-size: 16px;">Pengguna</a>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-category {{ request()->routeIs('admin.categories.*') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('admin.categories.*') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('admin.categories.index') }}" style="font-size: 16px;">Kategori</a>
                    </div>
                </div>
            </aside>

            <div class="flex-grow-1 d-flex flex-column">
                <nav class="navbar" style="height:60px; background-color:#009473;">
                    <div class="container-fluid mx-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium text-white" style="font-size: 18px">Dasbor Admin</span>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('logout') }}" class="btn btn-danger d-flex align-items-center gap-2">
                                Logout <i class="ti ti-logout"></i>
                            </a>
                        </div>
                    </div>
                </nav>
                <main class="flex-grow-1 p-4">
                    @yield('admin')
                </main>
            </div>
        </div>
    @elseif (Auth::check() && Auth::user()->role == 'officer')
        <div class="d-flex">
            <aside class="d-flex flex-column bg-dark text-white"
                style="width:300px; height:100vh; padding:20px; flex-shrink:0;">
                <a href="#" class="mx-auto my-2">
                    <img src="{{ asset('images/sipmas-logo-2.png') }}" alt="SIPMas Logo">
                </a>
                <hr>
                <div class="d-flex flex-column gap-4 mt-2">
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-home {{ request()->routeIs('officer.dashboard') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('officer.dashboard') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('officer.dashboard') }}" style="font-size: 16px;">Dasbor</a>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-message {{ request()->routeIs('officer.complaints.*') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('officer.complaints.*') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('officer.complaints.index') }}" style="font-size: 16px;">Keluhan</a>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <i class="ti ti-message-report {{ request()->routeIs('officer.responses.*') ? 'text-warning' : 'text-white' }}"
                            style="font-size: 24px;"></i>
                        <a class="{{ request()->routeIs('officer.responses.*') ? 'text-warning' : 'text-white' }} mt-1 fw-medium"
                            href="{{ route('officer.responses.index') }}" style="font-size: 16px;">Tanggapan</a>
                    </div>
                </div>
            </aside>

            <div class="flex-grow-1 d-flex flex-column">
                <nav class="navbar" style="height:60px; background-color:#009473;">
                    <div class="container-fluid mx-4 d-flex justify-content-between align-items-center">
                        <span class="fw-medium text-white" style="font-size: 18px">Dasbor Admin</span>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('logout') }}" class="btn btn-danger d-flex align-items-center gap-2">
                                Logout <i class="ti ti-logout"></i>
                            </a>
                        </div>
                    </div>
                </nav>
                <main class="flex-grow-1 p-4">
                    @yield('officer')
                </main>
            </div>
        </div>
    @elseif (Auth::check() && Auth::user()->role == 'citizen')
        <header>
            <nav class="navbar" style="background-color: #333333">
                <div class="container">
                    <a class="navbar-brand" href="{{ route('citizen.dashboard') }}">
                        <img src="{{ asset('images/sipmas-logo-2.png') }}" alt="SIPMas Logo"height="40">
                    </a>
                    <div class="d-flex gap-5 align-items-center justify-content-center">
                        <a href="{{ route('citizen.dashboard') }}" class="text-white">Buat Laporan</a>
                        <a href="{{ route('citizen.about') }}" class="text-white">Tentang</a>
                        <a href="{{ route('citizen.response') }}" class="text-white">Respon</a>
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout <i class="ti ti-logout"></i></a>
                    </div>
                </div>
            </nav>
        </header>
    @elseif(request()->routeIs('home'))
        <header>
            <nav class="navbar bg-transparent fixed-top shadow-none">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <img src="{{ asset('images/sipmas-logo-2.png') }}" alt="SIPMas Logo"height="40">
                        <div class="d-flex gap-4 align-items-center justify-content-center">
                            <a href="{{ route('login') }}" class="btn text-light shadow-none">Masuk</a>
                            <a href="{{ route('signup') }}" class="btn text-light"
                                style="background-color: #009473">Daftar</a>
                        </div>
                    </a>
                </div>
            </nav>
        </header>
    @endif

    @yield('content')

    @if (request()->routeIs('citizen.dashboard', 'citizen.about', 'citizen.response'))
        <footer style="background-color: #009473">
            <p class="text-center p-4 text-white fw-semibold mb-0">© Copyright 2025 SIPMas. Hak cipta dilindungi Undang-Undang.</p>
        </footer>
    @endif

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('script')
</body>

</html>

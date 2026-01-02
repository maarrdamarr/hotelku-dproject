<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hotel Booking</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-mxKVDNpjQ0sOB1p5MNDoAuCEi0aKBslZx2drXr/7EQo1gChX2NDVYqoQZnIcXtNCmieYw0eCQpZgdKzac8AjtA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet" integrity="sha512-ZxOkvqAh1vDLteA94ppIqhzyapMI2vlA38nSxrdbidKdvUSsfx8bVsgcuyo6edSxnl2xe50Tzw9uQWGWpZ6YGw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body { background-color: #f8f9fc; }
        .sidebar-brand-text { font-size: 1rem; }
        .sidebar .nav-item .nav-link { padding-top: .65rem; padding-bottom: .65rem; }
    </style>
</head>
<body id="page-top">
@auth
    @php
        $roleName = strtolower(auth()->user()->role->name ?? 'customer');
    @endphp
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ $roleName === 'admin' ? '/admin/dashboard' : '/' }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-hotel"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Hotelku</div>
            </a>

            <hr class="sidebar-divider my-0">

            @if($roleName === 'admin')
                <div class="sidebar-heading">Admin</div>
                <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="/admin/dashboard"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
                </li>
                <li class="nav-item {{ request()->is('admin/bookings') ? 'active' : '' }}">
                    <a class="nav-link" href="/admin/bookings"><i class="fas fa-fw fa-calendar-check"></i><span>Booking</span></a>
                </li>
                <li class="nav-item {{ request()->is('admin/payments') ? 'active' : '' }}">
                    <a class="nav-link" href="/admin/payments"><i class="fas fa-fw fa-money-bill-wave"></i><span>Pembayaran</span></a>
                </li>
                <hr class="sidebar-divider">
                <div class="sidebar-heading">Customer View</div>
                <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="/"><i class="fas fa-fw fa-building"></i><span>Hotel</span></a>
                </li>
            @elseif($roleName === 'kasir')
                <div class="sidebar-heading">Kasir</div>
                <li class="nav-item {{ request()->is('admin/bookings') ? 'active' : '' }}">
                    <a class="nav-link" href="/admin/bookings"><i class="fas fa-fw fa-calendar-check"></i><span>Booking</span></a>
                </li>
                <li class="nav-item {{ request()->is('admin/payments') ? 'active' : '' }}">
                    <a class="nav-link" href="/admin/payments"><i class="fas fa-fw fa-cash-register"></i><span>Kasir</span></a>
                </li>
                <hr class="sidebar-divider">
                <div class="sidebar-heading">Customer View</div>
                <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="/"><i class="fas fa-fw fa-building"></i><span>Daftar Hotel</span></a>
                </li>
            @else
                <div class="sidebar-heading">Pelanggan</div>
                <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                    <a class="nav-link" href="/"><i class="fas fa-fw fa-building"></i><span>Daftar Hotel</span></a>
                </li>
                <li class="nav-item {{ request()->is('my-bookings') ? 'active' : '' }}">
                    <a class="nav-link" href="/my-bookings"><i class="fas fa-fw fa-book"></i><span>Booking Saya</span></a>
                </li>
            @endif

            <hr class="sidebar-divider">
            <li class="nav-item">
                <form action="/logout" method="POST" class="m-0">
                    @csrf
                    <button class="nav-link btn btn-link text-start text-white ps-3"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2"></i>Logout</button>
                </form>
            </li>
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="fw-semibold text-primary text-uppercase">{{ $roleName }}</span>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="me-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()->full_name }}</span>
                                <i class="fas fa-user-circle fa-lg text-primary"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="/my-bookings"><i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i>Booking Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/logout" method="POST" class="px-3">
                                        @csrf
                                        <button class="btn btn-link p-0 text-start"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <div class="container-fluid">
                    @yield('content')
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                </div>
            </div>
        </div>
    </div>
@else
    <nav class="navbar navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">Hotelku</a>
            <div>
                <a href="/login" class="btn btn-outline-primary me-2">Login</a>
                <a href="/register" class="btn btn-primary">Register</a>
            </div>
        </div>
    </nav>
    <main class="container pb-5">
        @yield('content')
    </main>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', (e) => {
            e.preventDefault();
            document.body.classList.toggle('sidebar-toggled');
            document.querySelector('.sidebar').classList.toggle('toggled');
        });
    }
</script>
</body>
</html>

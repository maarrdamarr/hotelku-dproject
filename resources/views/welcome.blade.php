<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hotelku | Booking & Manajemen Hotel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color:#f8f9fc; }
        .section-block { padding: 80px 0; }
        .section-full { min-height: 90vh; display:flex; align-items:center; }
        .hero {
            position: relative;
            background: linear-gradient(120deg, rgba(13,110,253,0.75), rgba(111,66,193,0.75)),
                        url('https://images.unsplash.com/photo-1501117716987-c8e1ecb210af?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: #fff;
            padding: 6rem 0 5rem;
            overflow: hidden;
        }
        .hero::after {
            content:'';
            position:absolute; inset:0;
            background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.1), transparent 30%),
                        radial-gradient(circle at 80% 0%, rgba(255,255,255,0.08), transparent 30%);
            pointer-events:none;
        }
        .section-title { font-weight:700; color:#0b5ed7; }
        .muted { color:#6c757d; }
        .hotel-img {
            height: 160px;
            background-size: cover;
            background-position: center;
            border-radius: .75rem .75rem 0 0;
        }
        .nav-link.active { font-weight: 600; color:#0b5ed7 !important; }

        .about-hero {
            background: linear-gradient(120deg, rgba(0,0,0,0.55), rgba(11,110,253,0.45)),
                        url('https://images.unsplash.com/photo-1505761671935-60b3a7427bad?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: #fff;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">Hotelku</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-4">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#book">Pesan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#hotels">Hotel</a></li>
                    <li class="nav-item"><a class="nav-link" href="#promo">Promo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <header class="hero" id="home">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <p class="badge bg-light text-primary mb-3">Booking cepat, bayar mudah</p>
                    <h1 class="display-5 fw-bold mb-3">Kelola hotel, booking, dan pembayaran dalam satu dashboard elegan.</h1>
                    <p class="lead mb-4">Hotelku memudahkan pelanggan memesan kamar, kasir memproses pembayaran, dan admin memantau performa hotel secara real-time.</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="#hotels" class="btn btn-primary btn-lg"><i class="fas fa-calendar-check me-2"></i>Mulai Booking</a>
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-lg"><i class="fas fa-chart-line me-2"></i>Lihat Dashboard</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow" alt="Hotel preview">
                </div>
            </div>
        </div>
    </header>

    <section id="about" class="about-hero">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="display-6 fw-bold mb-3">Tentang Hotelku</h2>
                    <p class="lead mb-4">Platform yang menghubungkan pelanggan, kasir, dan admin dalam alur pemesanan kamar hotel yang cepat dan transparan.</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="#about-info" class="btn btn-light text-primary fw-semibold">Informasi Lanjutan</a>
                        <a href="#hotels" class="btn btn-outline-light">Lihat Hotel</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="container">
        <section id="about-info" class="section-block section-full">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title mb-2">Tentang Hotelku</h2>
                    <p class="muted mb-3">Platform terpadu untuk operasional hotel: pemesanan kamar, pembayaran, dan pemantauan revenue dalam satu tempat. Role admin, kasir, dan pelanggan memiliki akses yang jelas.</p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-white shadow-sm h-100">
                                <div class="text-primary fw-semibold mb-1"><i class="fas fa-bolt me-2"></i>Booking otomatis</div>
                                <div class="muted small">Kode booking unik, hitung malam & total otomatis.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3 bg-white shadow-sm h-100">
                                <div class="text-success fw-semibold mb-1"><i class="fas fa-money-bill-wave me-2"></i>Pembayaran</div>
                                <div class="muted small">Cash, transfer, e-wallet dengan status jelas.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 bg-white shadow-sm">
                        <h5 class="fw-semibold mb-3">Berita & Update</h5>
                        <div class="mb-3">
                            <span class="badge bg-primary-subtle text-primary me-2">Promo</span>
                            <strong>Diskon Akhir Tahun</strong>
                            <div class="muted small">Hemat hingga 20% untuk tipe Deluxe & Suite sepanjang Desember.</div>
                        </div>
                        <div>
                            <span class="badge bg-success-subtle text-success me-2">Fasilitas</span>
                            <strong>Upgrade Wi-Fi & Smart TV</strong>
                            <div class="muted small">Nikmati koneksi cepat dan hiburan terbaru di seluruh kamar.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="book" class="section-block section-full">
            <div class="p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-4">
                        <h4 class="fw-semibold mb-2">Cek Ketersediaan</h4>
                        <p class="muted mb-0">Masukkan tanggal menginap dan jumlah kamar untuk melihat pilihan hotel.</p>
                    </div>
                    <div class="col-lg-8">
                        <form class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Check-in</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Check-out</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Kamar</label>
                                <input type="number" class="form-control" value="1" min="1">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <a href="#hotels" class="btn btn-primary w-100">Lihat Hotel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        @php
            $hotelImages = [
                'https://images.unsplash.com/photo-1505761671935-60b3a7427bad?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1501117716987-c8e1ecb210af?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=800&q=80',
            ];
        @endphp
        @isset($hotels)
        <section id="hotels" class="section-block section-full">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-semibold mb-1">Lihat Hotel</h4>
                    <p class="muted mb-0">Telusuri daftar hotel dan pilih kamar.</p>
                </div>
                <a href="/my-bookings" class="btn btn-outline-primary d-none d-md-inline">Booking Saya</a>
            </div>
            @if($hotels->isEmpty())
                <div class="alert alert-light border">Belum ada hotel tersedia.</div>
            @else
                <div class="row g-4">
                @foreach($hotels as $hotel)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 hotel-card">
                            <div class="hotel-img" style="background-image:url('{{ $hotelImages[$loop->index % count($hotelImages)] }}');"></div>
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $hotel->name }}</h6>
                                        <span class="badge bg-primary-subtle text-primary">{{ $hotel->city }}</span>
                                    </div>
                                    <span class="text-muted small"><i class="fas fa-phone me-1"></i>{{ $hotel->phone }}</span>
                                </div>
                                <p class="text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($hotel->description,110) }}</p>
                                <a href="/hotel/{{ $hotel->id }}" class="btn btn-primary w-100 mt-2">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
            @endif
        </section>
        @endisset

        <section id="promo" class="section-block section-full">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-semibold mb-0">Promo Spesial</h5>
                            <span class="badge bg-danger text-white">Hot</span>
                        </div>
                        <p class="muted small mb-3">Manfaatkan promo terbatas untuk perjalanan berikutnya.</p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between"><span>Staycation Weekend</span><span class="fw-semibold text-danger">-15%</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>Corporate Booking</span><span class="fw-semibold text-primary">Free Meeting Room 2 Jam</span></li>
                            <li class="list-group-item d-flex justify-content-between"><span>Long Stay 7 Malam</span><span class="fw-semibold text-success">Gratis Laundry</span></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 bg-white shadow-sm h-100">
                        <h5 class="fw-semibold mb-3">Contact & Support</h5>
                        <div class="mb-2"><i class="fas fa-phone text-primary me-2"></i>Hotline: 0800-123-456</div>
                        <div class="mb-2"><i class="fas fa-envelope text-primary me-2"></i>support@hotelku.test</div>
                        <div class="mb-3"><i class="fas fa-map-marker-alt text-primary me-2"></i>Jakarta & Bandung</div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="mailto:support@hotelku.test" class="btn btn-primary">Kirim Email</a>
                            <a href="https://wa.me/6281234567890" class="btn btn-outline-primary" target="_blank">WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="section-block section-full">
            <div class="p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <h4 class="fw-semibold mb-2">Hubungi Hotelku</h4>
                        <p class="muted">Konsultasi kerja sama, listing hotel, atau dukungan teknis. Balasan maksimal 1x24 jam.</p>
                        <div class="d-flex gap-2 mt-3">
                            <a href="mailto:support@hotelku.test" class="btn btn-primary">Email Kami</a>
                            <a href="https://wa.me/6281234567890" class="btn btn-outline-primary" target="_blank">Chat WhatsApp</a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <form class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama</label>
                                <input type="text" class="form-control" placeholder="Nama Anda">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Email</label>
                                <input type="email" class="form-control" placeholder="alamat@email.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label small text-muted">Pesan</label>
                                <textarea rows="3" class="form-control" placeholder="Tulis pesan Anda..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-primary">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-4 bg-white border-top">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="text-muted small">Hotelku &copy; {{ date('Y') }}</span>
            <div class="d-flex gap-3">
                <a href="#about" class="text-muted small">About</a>
                <a href="#promo" class="text-muted small">Promo</a>
                <a href="#contact" class="text-muted small">Contact</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

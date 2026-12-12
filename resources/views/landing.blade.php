<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SIPRESPRO membantu admin, dosen, dan mahasiswa Program Studi BTP Polije mengelola presensi perkuliahan.">
    <meta name="theme-color" content="#072921">
    <title>SIPRESPRO — Presensi Perkuliahan BTP Polije</title>
    <link rel="icon" href="favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/landing.css">
    <script src="js/landing.js" defer></script>
</head>
<body>
    <a class="skip" href="#konten">Lewati ke konten</a>
    @php
        $portalUrl = auth()->check() ? route(auth()->user()->getDashboardRoute(), absolute: false) : route('login', absolute: false);
        $portalLabel = auth()->check() ? 'Buka dashboard' : 'Masuk ke portal';
    @endphp
    <header class="site-header">
        <nav class="shell nav" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('landing', absolute: false) }}" aria-label="SIPRESPRO, beranda">
                <span class="brand-icon"><i class="fa-solid fa-check-double" aria-hidden="true"></i></span>
                SIPRES<span>PRO</span>
            </a>
            <div class="nav-links">
                <a href="#fitur">Fitur</a>
                <a href="#alur">Cara kerja</a>
                <a href="#pengguna">Pengguna</a>
            </div>
            <a class="button button-nav" href="{{ $portalUrl }}">{{ $portalLabel }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </nav>
    </header>

    <main id="konten">
        <section class="hero" aria-labelledby="hero-title">
            <div class="shell hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow"><span></span> Program Studi BTP · Politeknik Negeri Jember</p>
                    <h1 id="hero-title">Presensi kuliah,<br><em>lebih teratur.</em></h1>
                    <p class="hero-description">SIPRESPRO menyatukan sesi perkuliahan, presensi berbasis lokasi, dan rekap kehadiran dalam satu portal untuk admin, dosen, dan mahasiswa.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="{{ $portalUrl }}">{{ $portalLabel }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        <a class="button button-quiet" href="#fitur">Jelajahi fitur <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                    </div>
                </div>

                <figure class="product">
                    <div class="product-window">
                        <div class="product-bar">
                            <div class="window-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                            <span>Ilustrasi portal presensi</span>
                        </div>
                        <div class="product-inner">
                            <div class="product-heading">
                                <div><small>Sesi perkuliahan</small><strong>Ringkasan kehadiran</strong></div>
                                <span class="status"><span></span> Sesi dibuka</span>
                            </div>
                            <div class="metrics">
                                <div><small>Hadir</small><strong>24</strong></div>
                                <div><small>Izin / Sakit</small><strong>3</strong></div>
                                <div><small>Peserta</small><strong>30</strong></div>
                            </div>
                            <div class="chart">
                                <div class="chart-heading"><strong>Tren kehadiran</strong><small>5 sesi terakhir</small></div>
                                <div class="bars" role="img" aria-label="Contoh grafik jumlah hadir dalam lima sesi">
                                    <span style="--height: 50%"></span><span style="--height: 69%"></span><span style="--height: 59%"></span><span style="--height: 83%"></span><span style="--height: 92%"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <figcaption class="location-card">
                        <span class="feature-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                        <span><strong>Lokasi terverifikasi</strong><small>Contoh presensi dalam radius sesi</small></span>
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    </figcaption>
                </figure>
            </div>
        </section>

        <section class="section shell" id="fitur" aria-labelledby="fitur-title">
            <div class="section-heading">
                <p class="section-label">Fitur SIPRESPRO</p>
                <h2 id="fitur-title">Dari sesi kuliah hingga rekap.</h2>
                <p>Kelola pertemuan, catat kehadiran, dan tinjau hasilnya di portal yang sama.</p>
            </div>
            <div class="cards">
                <article class="card" data-reveal>
                    <span class="feature-icon"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i></span>
                    <h3>Pengelolaan sesi</h3>
                    <p>Dosen menetapkan tanggal, jam, dan lokasi pertemuan serta dapat membuka atau menutup sesi presensi.</p>
                </article>
                <article class="card" data-reveal>
                    <span class="feature-icon"><i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i></span>
                    <h3>Presensi berbasis lokasi</h3>
                    <p>Saat mahasiswa memilih Hadir, portal memeriksa apakah koordinatnya berada dalam radius lokasi pertemuan.</p>
                </article>
                <article class="card" data-reveal>
                    <span class="feature-icon"><i class="fa-solid fa-chart-column" aria-hidden="true"></i></span>
                    <h3>Rekap dan riwayat</h3>
                    <p>Dosen dapat meninjau dan mengekspor presensi per sesi. Mahasiswa dapat melihat riwayat presensinya.</p>
                </article>
            </div>
        </section>

        <section class="workflow section" id="alur" aria-labelledby="alur-title">
            <div class="shell workflow-grid">
                <div class="section-heading">
                    <p class="section-label">Cara kerja</p>
                    <h2 id="alur-title">Tiga langkah untuk mencatat kehadiran.</h2>
                </div>
                <ol class="steps">
                    <li data-reveal><span>01</span><div><h3>Siapkan pertemuan</h3><p>Admin menyiapkan data kelas. Dosen mengatur waktu dan lokasi sesi perkuliahan.</p></div></li>
                    <li data-reveal><span>02</span><div><h3>Isi presensi</h3><p>Mahasiswa membuka sesi yang tersedia dan memilih status Hadir, Izin, atau Sakit.</p></div></li>
                    <li data-reveal><span>03</span><div><h3>Tinjau hasil</h3><p>Dosen memeriksa rekap sesi, sementara admin dapat mengoreksi status presensi bila diperlukan.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="section shell" id="pengguna" aria-labelledby="pengguna-title">
            <div class="section-heading">
                <p class="section-label">Akses pengguna</p>
                <h2 id="pengguna-title">Satu portal, tiga peran.</h2>
            </div>
            <div class="cards roles">
                <article class="card" data-reveal><h3>Admin</h3><p>Mengelola akun, semester, kelas, dan data presensi.</p></article>
                <article class="card" data-reveal><h3>Dosen</h3><p>Mengelola pertemuan dan memeriksa rekap kelas yang diampu.</p></article>
                <article class="card" data-reveal><h3>Mahasiswa</h3><p>Mengisi presensi dan meninjau riwayat kehadiran pribadi.</p></article>
            </div>
        </section>

        <section class="shell" aria-labelledby="portal-title">
            <div class="portal">
                <div><h2 id="portal-title">Sudah punya akun SIPRESPRO?</h2><p>Akses dashboard presensi sesuai peran Anda.</p></div>
                <a class="button button-primary" href="{{ $portalUrl }}">{{ $portalLabel }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>
    </main>

    <footer class="shell footer">
        <a class="brand" href="{{ route('landing', absolute: false) }}" aria-label="SIPRESPRO, beranda"><span class="brand-icon"><i class="fa-solid fa-check-double" aria-hidden="true"></i></span>SIPRES<span>PRO</span></a>
        <p>Program Studi BTP · Politeknik Negeri Jember</p>
    </footer>
</body>
</html>

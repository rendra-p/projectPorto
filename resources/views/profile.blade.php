<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $organization['name'] }} | Profil Organisasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Prata&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6efe2;
            --paper: #fff9ef;
            --text: #2c1f14;
            --muted: #6b5241;
            --brand: #a64a1f;
            --teal: #1f756a;
            --gold: #d7a34f;
            --line: #e9d6bd;
            --shadow: 0 18px 35px rgba(53, 31, 15, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Manrope", "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 12%, rgba(226, 167, 91, 0.38), transparent 42%),
                radial-gradient(circle at 88% 16%, rgba(46, 120, 112, 0.24), transparent 38%),
                var(--bg);
            line-height: 1.65;
        }

        .container {
            width: min(1160px, 92%);
            margin: 0 auto;
        }

        .floating-shape {
            position: fixed;
            width: 240px;
            aspect-ratio: 1;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.33;
            z-index: -1;
        }

        .shape-a {
            top: 10%;
            left: -80px;
            background: #dca767;
        }

        .shape-b {
            bottom: 8%;
            right: -80px;
            background: #4b9d8f;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 20;
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(9px);
            background: rgba(246, 239, 226, 0.88);
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 0.9rem 0;
        }

        .brand {
            font-weight: 800;
            letter-spacing: 0.4px;
            color: var(--brand);
        }

        nav {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: var(--text);
            font-weight: 650;
            font-size: 0.93rem;
            padding: 0.2rem 0.35rem;
            border-radius: 0.4rem;
            transition: 0.2s ease;
        }

        nav a:hover {
            color: var(--brand);
            background: rgba(255, 255, 255, 0.62);
        }

        main {
            padding-bottom: 2.2rem;
        }

        section {
            padding: 3.3rem 0;
            animation: fade-up 0.8s ease both;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.02fr 1fr;
            gap: 1.5rem;
            align-items: center;
            padding-top: 4rem;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--teal);
            background: rgba(31, 117, 106, 0.08);
            border: 1px solid rgba(31, 117, 106, 0.18);
            border-radius: 999px;
            padding: 0.36rem 0.75rem;
        }

        h1,
        h2,
        h3,
        h4 {
            margin: 0;
            line-height: 1.2;
        }

        h1 {
            font-family: "Prata", Georgia, serif;
            font-size: clamp(2.1rem, 5vw, 3.65rem);
            margin: 0.8rem 0;
            max-width: 14ch;
        }

        .lead {
            margin: 0;
            color: var(--muted);
            max-width: 60ch;
        }

        .hero-actions {
            display: flex;
            gap: 0.8rem;
            margin-top: 1.4rem;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 0.7rem 1rem;
            border-radius: 0.7rem;
            border: 1px solid transparent;
            transition: 0.2s ease;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
            box-shadow: 0 10px 20px rgba(166, 74, 31, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-ghost {
            color: var(--teal);
            border-color: var(--teal);
            background: rgba(31, 117, 106, 0.06);
        }

        .hero-panel {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 1.2rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            min-height: 420px;
        }

        .hero-panel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-panel::after {
            content: "";
            position: absolute;
            inset: auto 0 0;
            height: 52%;
            background: linear-gradient(180deg, transparent, rgba(18, 33, 40, 0.78));
        }

        .hero-meta {
            position: absolute;
            bottom: 1rem;
            left: 1rem;
            right: 1rem;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.7rem;
        }

        .meta-box {
            background: rgba(255, 252, 245, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 0.72rem;
            padding: 0.6rem;
            text-align: center;
        }

        .meta-box strong {
            display: block;
            color: var(--brand);
            font-size: 1.1rem;
            line-height: 1.1;
        }

        .meta-box span {
            font-size: 0.74rem;
            color: var(--muted);
            font-weight: 600;
        }

        .section-head {
            margin-bottom: 1.4rem;
        }

        .section-head h2 {
            font-family: "Prata", Georgia, serif;
            font-size: clamp(1.65rem, 2.8vw, 2.3rem);
            margin-bottom: 0.5rem;
        }

        .section-head p {
            margin: 0;
            color: var(--muted);
            max-width: 68ch;
        }

        .split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .card {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 1rem;
            padding: 1rem;
            box-shadow: 0 12px 26px rgba(53, 31, 15, 0.06);
        }

        .card h4 {
            margin-bottom: 0.45rem;
        }

        .card p {
            margin: 0;
            color: var(--muted);
            font-size: 0.93rem;
        }

        .program-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .program-card {
            padding: 1.1rem;
            border-radius: 1rem;
            background: linear-gradient(180deg, #fff8ea, #fffdf8);
            border: 1px solid #edd9bf;
            box-shadow: 0 14px 26px rgba(53, 31, 15, 0.06);
            position: relative;
            overflow: hidden;
        }

        .program-card::before {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(166, 74, 31, 0.09);
            right: -28px;
            top: -28px;
        }

        .program-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.7rem;
            display: grid;
            place-items: center;
            background: rgba(31, 117, 106, 0.1);
            color: var(--teal);
            font-weight: 800;
            margin-bottom: 0.7rem;
        }

        .program-card h4 {
            margin-bottom: 0.45rem;
        }

        .program-card p {
            margin: 0;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .agenda {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.8rem;
        }

        .agenda li {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 0.92rem;
            padding: 0.92rem;
        }

        .agenda li strong {
            color: var(--brand);
            display: block;
            margin-bottom: 0.2rem;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 1rem;
            overflow: hidden;
            min-height: 235px;
            border: 1px solid #e6d6c2;
            box-shadow: 0 14px 26px rgba(42, 28, 16, 0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transform: scale(1.02);
            transition: transform 0.25s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-caption {
            position: absolute;
            inset: auto 0 0;
            padding: 0.8rem;
            background: linear-gradient(180deg, transparent, rgba(15, 28, 35, 0.82));
            color: #fff;
        }

        .gallery-caption span {
            display: inline-block;
            font-size: 0.72rem;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 999px;
            padding: 0.2rem 0.52rem;
            margin-bottom: 0.35rem;
            color: #f4dfbe;
            font-weight: 700;
        }

        .gallery-caption h4 {
            font-size: 0.96rem;
            font-weight: 700;
        }

        .contact-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .contact-panel,
        .form-panel {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 1rem;
            padding: 1rem;
        }

        .contact-panel p {
            margin: 0.55rem 0;
            color: var(--muted);
        }

        .contact-panel strong {
            color: var(--text);
        }

        form {
            display: grid;
            gap: 0.72rem;
        }

        input,
        textarea {
            width: 100%;
            padding: 0.72rem;
            border-radius: 0.7rem;
            border: 1px solid #e3cdb2;
            background: #fffdfa;
            font: inherit;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            border: 0;
            border-radius: 0.72rem;
            padding: 0.75rem 1rem;
            background: var(--teal);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        footer {
            border-top: 1px solid var(--line);
            padding: 1rem 0 2.2rem;
            color: var(--muted);
            font-size: 0.9rem;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 980px) {
            .hero,
            .split,
            .contact-wrap {
                grid-template-columns: 1fr;
            }

            .hero-panel {
                min-height: 360px;
            }

            .program-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 680px) {
            nav {
                display: none;
            }

            section {
                padding: 2.5rem 0;
            }

            .hero {
                padding-top: 2.6rem;
            }

            .hero-meta {
                grid-template-columns: 1fr;
            }

            .program-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="floating-shape shape-a" aria-hidden="true"></div>
<div class="floating-shape shape-b" aria-hidden="true"></div>

<header>
    <div class="container topbar">
        <div class="brand">{{ $organization['name'] }}</div>
        <nav>
            <a href="#tentang">Tentang</a>
            <a href="#program">Program</a>
            <a href="#agenda">Agenda</a>
            <a href="#galeri">Galeri</a>
            <a href="#kontak">Kontak</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="hero">
        <div>
            <span class="pill">Organisasi Seni Budaya Nusantara</span>
            <h1>{{ $organization['name'] }}</h1>
            <p class="lead"><strong>{{ $organization['tagline'] }}</strong> {{ $organization['description'] }}</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="#program">Lihat Program</a>
                <a class="btn btn-ghost" href="#kontak">Ajak Kolaborasi</a>
            </div>
        </div>

        <article class="hero-panel">
            <img src="{{ asset('images/culture/hero-dance.svg') }}" alt="Ilustrasi pertunjukan seni budaya" loading="lazy">
            <div class="hero-meta">
                @foreach ($highlights as $item)
                    <div class="meta-box">
                        <strong>{{ $item['value'] }}</strong>
                        <span>{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <section id="tentang">
        <div class="section-head">
            <h2>Tentang Kami</h2>
            <p>Kami membangun ruang belajar, pertunjukan, dan kolaborasi lintas generasi agar seni budaya tetap relevan serta berdampak untuk masyarakat.</p>
        </div>

        <div class="split">
            <article class="card">
                <h4>Visi</h4>
                <p>Menjadi pusat ekosistem seni budaya yang inklusif, kreatif, dan berkelanjutan di tingkat lokal maupun nasional.</p>
            </article>
            <article class="card">
                <h4>Misi</h4>
                <p>Menguatkan edukasi seni, memperluas akses panggung bagi pelaku budaya, dan menghubungkan tradisi dengan inovasi digital.</p>
            </article>
        </div>
    </section>

    <section id="program">
        <div class="section-head">
            <h2>Program Unggulan</h2>
            <p>Setiap program dirancang untuk pengembangan kapasitas seniman, pendidikan publik, dan aktivasi ruang budaya yang berkelanjutan.</p>
        </div>

        <div class="program-grid">
            @foreach ($programs as $program)
                <article class="program-card">
                    <div class="program-icon">{{ $loop->iteration }}</div>
                    <h4>{{ $program['title'] }}</h4>
                    <p>{{ $program['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section id="agenda">
        <div class="section-head">
            <h2>Agenda Terdekat</h2>
            <p>Rangkaian aktivitas terbuka untuk publik, komunitas, dan mitra kolaborator.</p>
        </div>

        <div class="split">
            <ul class="agenda">
                <li>
                    <strong>15 April 2026</strong>
                    Pentas kolaborasi tari dan musik tradisi di Taman Budaya Kota.
                </li>
                <li>
                    <strong>28 April 2026</strong>
                    Workshop manajemen produksi pertunjukan untuk komunitas muda.
                </li>
                <li>
                    <strong>12 Mei 2026</strong>
                    Pameran karya kriya dan bincang kreatif bersama maestro lokal.
                </li>
            </ul>

            <article class="card">
                <h4>Terbuka Untuk Mitra Baru</h4>
                <p>Kami menerima kemitraan untuk program pendidikan seni, sponsorship acara, serta aktivasi budaya di sekolah dan ruang publik.</p>
                <p><strong>Berdiri sejak {{ $organization['founded'] }}</strong> dan berpusat di {{ $organization['city'] }}.</p>
            </article>
        </div>
    </section>

    <section id="galeri">
        <div class="section-head">
            <h2>Galeri Kegiatan</h2>
            <p>Dokumentasi visual kegiatan komunitas kami dari panggung pertunjukan, ruang belajar, hingga sesi kolaborasi lintas disiplin.</p>
        </div>

        <div class="gallery-grid">
            @foreach ($galleries as $gallery)
                <article class="gallery-item">
                    <img src="{{ asset($gallery['image']) }}" alt="{{ $gallery['title'] }}" loading="lazy">
                    <div class="gallery-caption">
                        <span>{{ $gallery['category'] }}</span>
                        <h4>{{ $gallery['title'] }}</h4>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section id="kontak">
        <div class="section-head">
            <h2>Kontak dan Kolaborasi</h2>
            <p>Hubungi kami untuk kerja sama program, pendampingan komunitas, atau partisipasi kegiatan budaya.</p>
        </div>

        <div class="contact-wrap">
            <article class="contact-panel">
                <h4>Informasi Kontak</h4>
                <p><strong>Alamat:</strong> {{ $contacts['address'] }}</p>
                <p><strong>Email:</strong> {{ $contacts['email'] }}</p>
                <p><strong>Telepon:</strong> {{ $contacts['phone'] }}</p>
                <p><strong>Instagram:</strong> {{ $contacts['instagram'] }}</p>
            </article>

            <article class="form-panel">
                <h4>Kirim Pesan</h4>
                <form>
                    <input type="text" name="nama" placeholder="Nama lengkap" aria-label="Nama lengkap">
                    <input type="email" name="email" placeholder="Email aktif" aria-label="Email aktif">
                    <textarea name="pesan" placeholder="Tuliskan kebutuhan kolaborasi Anda" aria-label="Pesan"></textarea>
                    <button type="button">Kirim Pesan</button>
                </form>
            </article>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        &copy; {{ date('Y') }} {{ $organization['name'] }}. Semua hak cipta dilindungi.
    </div>
</footer>
</body>
</html>

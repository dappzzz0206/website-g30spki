<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monumen Digital - Sejarah G30S/PKI</title>
    <!-- Google Fonts Fix -->
    <link href="https://googleapis.com" rel="stylesheet">
        <style>
        :root { --primary: #8b0000; --primary-light: #b22222; --dark: #121212; --surface: #1e1e1e; --text: #e0e0e0; --text-muted: #a0a0a0; }
        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background-color: var(--dark); color: var(--text); padding-top: 60px; }
        nav { position: fixed; top: 0; width: 100%; background: rgba(18, 18, 18, 0.95); border-bottom: 2px solid var(--primary); z-index: 1000; display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; }
        .logo { font-family: 'Cinzel', serif; color: var(--primary); font-size: 1.5rem; text-decoration: none; }
        .nav-links { display: flex; list-style: none; gap: 2rem; }
        .nav-links a { color: var(--text); text-decoration: none; font-weight: 600; }
        
        /* BAGIAN HEADER YANG SUDAH DIBERI FOTO LATAR BELAKANG */
        header { 
            height: 90vh; /* Menaikkan tinggi area banner dari 60vh menjadi 90vh */
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        url("{{ asset('img/Monumen.jpg') }}") 
                        no-repeat center bottom/cover; /* Mengubah fokus posisi dari 'center' menjadi 'bottom' */
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            text-align: center; 
        }
        

        header h1 { font-family: 'Cinzel', serif; font-size: 3.5rem; color: #fff; }
        section { padding: 4rem 10%; }
        section h2 { font-family: 'Cinzel', serif; font-size: 2.5rem; color: var(--primary-light); text-align: center; margin-bottom: 3rem; }
        .timeline { position: relative; max-width: 800px; margin: 0 auto; }
        .timeline::after { content: ''; position: absolute; width: 4px; background: var(--primary); top: 0; bottom: 0; left: 50%; margin-left: -2px; }
        .timeline-container { padding: 10px 40px; position: relative; width: 50%; }
        .left { left: 0; } .right { left: 50%; }
        .content { padding: 1.5rem; background: var(--surface); border-radius: 6px; }
        .pahlawan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem; }
        .pahlawan-card { background: var(--surface); border-radius: 8px; text-align: center; padding: 1.5rem; border: 1px solid #333; }
        .pahlawan-avatar { width: 70px; height: 70px; background: #444; border-radius: 50%; margin: 0 auto 1rem auto; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #fff; border: 2px solid var(--primary); }
        footer { text-align: center; padding: 2rem; background: #0b0b0b; margin-top: 4rem; color: var(--text-muted); }
        @media screen and (max-width: 768px) { .timeline::after { left: 31px; } .timeline-container { width: 100%; padding-left: 70px; } .right { left: 0; } }
    </style>

</head>
<body>
    <nav>
        <!-- Menggunakan nama rute dinamis 'home' -->
        <a href="{{ route('home') }}" class="logo">G30S/PKI</a>
        <ul class="nav-links">
            <li><a href="#kronologi">Kronologi</a></li>
            <li><a href="#tokoh-pki">Profil Aidit</a></li> 
            <li><a href="{{ route('admin.dashboard') }}" style="color: var(--primary-light)">Ke Dashboard Admin &rarr;</a></li>
        </ul>
    </nav>

    <header>
        <h1>MENOLAK LUPA</h1>
        <p>Catatan Dokumentasi Sejarah Gerakan 30 September 1965</p>
    </header>

   <section id="kronologi">
        <h2>Kronologi Peristiwa</h2>
        <div class="timeline">
            @forelse($timelines as $time)
                <div class="timeline-container {{ $time->posisi }}">
                    <div class="content">
                        <span style="color: var(--primary-light); font-weight: bold;">{{ $time->waktu }}</span>
                        <h3 style="margin: 0.5rem 0; color: #fff;">{{ $time->judul }}</h3>
                        <p style="color: var(--text-muted);">{{ $time->deskripsi }}</p>
                    </div>
                </div>
            @empty
                <p style="text-align: center; color: var(--text-muted);">Belum ada data kronologi. Silakan isi lewat Dashboard Admin.</p>
            @endforelse
        </div>
    </section>

    <!-- Section Biodata Tokoh D.N. Aidit (Sudah Diperbarui dengan Foto & Lencana) -->
    <section id="tokoh-pki" style="background-color: var(--dark); padding: 5rem 10%;">
        <h2>Profil Pemimpin PKI</h2>
        <p style="text-align: center; margin-bottom: 3rem; color: var(--text-muted);">
            Informasi mengenai pemimpin terakhir CC-PKI yang menjadi tokoh sentral dalam ketegangan politik 1965 [D. N. Aidit - Wikipedia bahasa Indonesia, ensiklopedia bebas].
        </p>
        
                <!-- Kolom 2: Teks Biodata Lengkap -->
                <div style="flex: 2; min-width: 280px; display: flex; flex-direction: column; gap: 1rem;">
                    <div style="border-bottom: 1px solid #333; padding-bottom: 0.5rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <strong style="color: var(--primary-light);">Nama Lengkap:</strong>
                        <span>Dipa Nusantara Aidit (Achmad Aidit)</span>
                    </div>
                    <div style="border-bottom: 1px solid #333; padding-bottom: 0.5rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <strong style="color: var(--primary-light);">Tempat & Tanggal Lahir:</strong>
                        <span>Tanjung Pandan, Belitung, 30 Juli 1923</span>
                    </div>
                    <div style="border-bottom: 1px solid #333; padding-bottom: 0.5rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <strong style="color: var(--primary-light);">Jabatan Utama:</strong>
                        <span>Ketua Central Committee (CC) PKI (1959–1965) [D. N. Aidit - Wikipedia bahasa Indonesia, ensiklopedia bebas]</span>
                    </div>
                    <div style="border-bottom: 1px solid #333; padding-bottom: 0.5rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <strong style="color: var(--primary-light);">Jabatan Pemerintahan:</strong>
                        <span>Wakil Ketua MPRS (1960–1965)</span>
                    </div>
                    <div style="border-bottom: 1px solid #333; padding-bottom: 0.5rem; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                        <strong style="color: var(--primary-light);">Wafat:</strong>
                        <span>22 November 1965 (Boyolali, Jawa Tengah)</span>
                    </div>
                    <div style="padding-top: 0.5rem;">
                        <strong style="color: var(--primary-light); display: block; margin-bottom: 0.5rem;">Catatan Sejarah:</strong>
                        <p style="color: var(--text-muted); font-size: 0.95rem; text-align: justify; line-height: 1.5; margin: 0;">
                            Di bawah kepemimpinannya, PKI berkembang menjadi salah satu partai komunis terbesar di dunia di luar blok Uni Soviet dan China [D. N. Aidit - Wikipedia bahasa Indonesia, ensiklopedia bebas]. Pasca peristiwa kegagalan Gerakan 30 September 1965, ia melarikan diri ke Jawa Tengah, hingga akhirnya ditangkap dan dieksekusi oleh pihak militer di Boyolali.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <!-- Salin baris di bawah ini untuk mengganti baris yang error -->
        <p>&copy; 2026 Arsip Digital Sejarah Indonesia</p>
    </footer>

</body>
</html>

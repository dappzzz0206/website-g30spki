<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Input Konten Sejarah</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #121212; color: #e0e0e0; padding: 2rem; }
        .container { max-width: 1000px; margin: 0 auto; }
        h1, h2 { color: #b22222; margin-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 3rem; }
        .card { background: #1e1e1e; padding: 1.5rem; border-radius: 8px; border: 1px solid #333; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        input, textarea, select { width: 100%; padding: 0.5rem; margin-bottom: 1rem; background: #2c2c2c; border: 1px solid #444; color: #fff; border-radius: 4px; }
        button { background: #8b0000; color: #fff; border: none; padding: 0.7rem 1.5rem; cursor: pointer; font-weight: bold; border-radius: 4px; }
        button:hover { background: #b22222; }
        .alert { background: #1b5e20; color: #fff; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #333; }
        th { background: #222; }
        .btn-delete { background: #d32f2f; padding: 0.3rem 0.7rem; font-size: 0.8rem; border-radius: 3px; color: white; border: none; cursor: pointer; }
        .nav-btn { background: #444; color: #fff; text-decoration: none; padding: 0.5rem 1rem; border-radius: 4px; display: inline-block; margin-bottom: 2rem; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Tombol kembali yang menggunakan nama rute dinamis 'home' -->
        <a href="{{ route('home') }}" class="nav-btn">&larr; Kembali ke Beranda Utama</a>

        <h1>Dashboard Manajemen Konten Sejarah</h1>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="grid">
            <!-- Form Input Lini Masa -->
            <div class="card">
                <h2>+ Tambah Lini Masa</h2>
                <form action="{{ route('timeline.store') }}" method="POST">
                    @csrf
                    <label>Waktu Kejadian</label>
                    <input type="text" name="waktu" placeholder="Contoh: 1 Oktober 1965 (Dini Hari)" required>
                    <label>Judul Kejadian</label>
                    <input type="text" name="judul" placeholder="Contoh: Peristiwa Lubang Buaya" required>
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tulis rincian sejarah di sini..." required></textarea>
                    <label>Posisi Tampilan</label>
                    <select name="posisi">
                        <option value="left">Kiri (Left)</option>
                        <option value="right">Kanan (Right)</option>
                    </select>
                    <button type="submit">Simpan Lini Masa</button>
                </form>
            </div>

            <!-- Form Input Tokoh Pahlawan -->
            <div class="card">
                <h2>+ Tambah Pahlawan</h2>
                <form action="{{ route('pahlawan.store') }}" method="POST">
                    @csrf
                    <label>Nama Lengkap Tokoh</label>
                    <input type="text" name="nama" placeholder="Contoh: Jend. Ahmad Yani" required>
                    <label>Jabatan Terakhir</label>
                    <input type="text" name="jabatan" placeholder="Contoh: Menteri Panglima Angkatan Darat" required>
                    <label>Inisial Profil (Maks 3 Huruf)</label>
                    <input type="text" name="inisial" placeholder="Contoh: AY" maxlength="3" required>
                    <button type="submit">Simpan Pahlawan</button>
                </form>
            </div>
        </div>

        <!-- List Data Kronologi untuk Dihapus -->
        <div class="card">
            <h2>Daftar Lini Masa Konten</h2>
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Judul</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($timelines as $time)
                    <tr>
                        <td>{{ $time->waktu }}</td>
                        <td>{{ $time->judul }}</td>
                        <td>
                            <form action="{{ route('timeline.destroy', $time->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>

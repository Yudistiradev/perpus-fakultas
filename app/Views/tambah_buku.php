<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Buku - Admin UDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- 1. ANIMASI BACKGROUND GERAK-GERAK --- */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Perpaduan warna Biru UDB, Ungu, dan Cyan */
            background: linear-gradient(-45deg, #0f172a, #1e3a8a, #3b82f6, #0ea5e9);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite; /* Gerak setiap 15 detik */
            min-height: 100vh;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* --- 2. CARD GLASS EFFECT --- */
        .card-custom {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            background: rgba(255, 255, 255, 0.95); /* Putih agak transparan */
            backdrop-filter: blur(10px); /* Efek blur di belakangnya */
        }
        
        .form-label { font-weight: 700; font-size: 0.85rem; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control, .form-select {
            border-radius: 10px; padding: 12px; border: 2px solid #e2e8f0; font-weight: 500;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        /* TOMBOL KEREN */
        .btn-simpan {
            background: linear-gradient(to right, #1e3a8a, #2563eb);
            border: none; padding: 12px; font-weight: bold; transition: 0.3s;
        }
        .btn-simpan:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3); }
        
        .btn-kembali {
            background: #f1f5f9; color: #64748b; border: none; padding: 12px; font-weight: 700; transition: 0.3s;
        }
        .btn-kembali:hover { background: #e2e8f0; color: #1e3a8a; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-4">

    <div class="card card-custom w-100" style="max-width: 700px;">
        <div class="card-body p-4 p-md-5">
            
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold m-0" style="color: #1e3a8a;">Tambah Buku</h2>
                    <p class="text-muted m-0 small">Masukkan data koleksi perpustakaan baru.</p>
                </div>
                <a href="/dashboard" class="btn btn-light rounded-circle shadow-sm text-muted">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>

            <form action="/buku/simpan" method="post" enctype="multipart/form-data">
                
                <div class="mb-4">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Pemrograman Web Lanjut..." required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Pengarang</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" name="pengarang" class="form-control border-start-0 ps-0" placeholder="Nama Penulis" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Penerbit</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-building"></i></span>
                            <input type="text" name="penerbit" class="form-control border-start-0 ps-0" placeholder="Nama Penerbit" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" placeholder="2025" min="1900" max="2099" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Stok Buku</label>
                        <input type="number" name="stok" class="form-control" placeholder="0" min="1" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Kategori (Jurusan)</label>
                    <select name="id_kategori" class="form-select">
                        <option value="1">Teknik Informatika (S1)</option>
                        <option value="2">Sistem Informasi (S1)</option>
                        <option value="3">Tek. Rekayasa Perangkat Lunak (D4)</option>
                        <option value="4">Teknik Komputer (D3)</option> </select>
                </div>

                <div class="mb-5">
                    <label class="form-label">Upload Cover</label>
                    <input type="file" name="sampul" class="form-control" accept="image/*">
                    <div class="form-text text-muted small">*Format JPG/PNG, Maks 2MB.</div>
                </div>

                <div class="d-grid gap-2 d-md-flex">
                    <a href="/dashboard" class="btn btn-kembali w-100 rounded-3">
                        <i class="bi bi-arrow-left me-2"></i>Batal & Kembali
                    </a>
                    <button type="submit" class="btn btn-primary btn-simpan w-100 rounded-3 text-white">
                        <i class="bi bi-save2-fill me-2"></i>Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html> 
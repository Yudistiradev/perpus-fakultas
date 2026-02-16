<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin - UDB</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body { background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        /* SIDEBAR */
        .sidebar {
            width: 260px; height: 100vh; background: #1e3a8a; 
            position: fixed; top: 0; left: 0; padding: 25px 15px; color: white; z-index: 100;
            display: flex; flex-direction: column;
        }
        
        .brand { 
            margin-bottom: 40px; display: flex; align-items: center; gap: 10px;
            color: white; text-decoration: none; padding-left: 5px;
        }
        .brand-logo { width: 45px; height: auto; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); }
        .brand-text { font-size: 1.2rem; font-weight: 800; letter-spacing: 0.5px; }

        .nav-link {
            color: rgba(255,255,255,0.8); padding: 12px 15px; border-radius: 10px; margin-bottom: 5px;
            text-decoration: none; display: flex; align-items: center; transition: 0.3s; font-weight: 500;
        }   
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.15); color: white; transform: translateX(5px); }
        .nav-link i { margin-right: 12px; font-size: 1.2rem; }

        /* MAIN CONTENT */
        .main-content { margin-left: 260px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 15px 25px; border-radius: 16px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        
        .stat-card {
            background: white; border-radius: 16px; padding: 25px; border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.03); position: relative; overflow: hidden; transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .stat-icon { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.1; color: #1e3a8a; }

        @keyframes pulse-custom {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }
        
        .btn-add-pulse i { animation: pulse-custom 2s infinite; display: inline-block; border-radius: 50%; }

        .table-card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        .table thead th { background: #F1F5F9; color: #475569; font-weight: 700; border: none; padding: 15px; font-size: 0.9rem; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }
        .img-cover { width: 40px; height: 60px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .footer { margin-top: 50px; text-align: center; color: #94a3b8; font-size: 0.85rem; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; padding: 15px 10px; }
            .brand-text, .nav-link span { display: none; }
            .brand { justify-content: center; padding: 0; }
            .main-content { margin-left: 70px; padding: 20px; }
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <a href="#" class="brand">
            <img src="/img/logo_udb.png" alt="Logo" class="brand-logo">
            <span class="brand-text">ADMIN UDB</span>
        </a>

        <a href="/dashboard" class="nav-link active"><i class="bi bi-grid-fill"></i> <span>Dashboard</span></a>
        <a href="/buku/tambah" class="nav-link"><i class="bi bi-plus-square-fill"></i> <span>Input Buku</span></a>
        <a href="/data-user" class="nav-link"><i class="bi bi-people-fill"></i> <span>Data User</span></a>
        
        <a href="/admin/peminjaman" class="nav-link"><i class="bi bi-journal-check"></i> <span>Data Peminjaman</span></a>
        
        <div style="margin-top: auto;">
            <a href="/logout" class="nav-link text-danger bg-white bg-opacity-10"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
        </div>
    </nav>

    <div class="main-content">
        <div class="header">
            <div>
                <h4 class="fw-bold m-0 text-dark">Dashboard Admin</h4>
                <p class="text-muted m-0 small">Sistem Informasi Perpustakaan</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-block">Halo, <?= session()->get('username'); ?></span>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-person-fill"></i>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h6 class="text-muted fw-bold mb-1">Total Koleksi</h6>
                    <h2 class="fw-bold text-primary m-0"><?= count($buku); ?></h2>
                    <span class="badge bg-primary bg-opacity-10 text-primary mt-2 rounded-pill px-3">Buku Terdaftar</span>
                    <i class="bi bi-journal-bookmark-fill stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h6 class="text-muted fw-bold mb-1">Stok Tersedia</h6>
                    <h2 class="fw-bold text-success m-0"><?php $totalStok = 0; foreach($buku as $b) $totalStok += $b['stok']; echo $totalStok; ?></h2>
                    <span class="badge bg-success bg-opacity-10 text-success mt-2 rounded-pill px-3">Unit Buku</span>
                    <i class="bi bi-box-seam-fill stat-icon text-success"></i>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h6 class="text-muted fw-bold mb-1">Pinjaman Aktif</h6>
                    <h2 class="fw-bold text-warning m-0">12</h2> <span class="badge bg-warning bg-opacity-10 text-warning mt-2 rounded-pill px-3">Sedang Keluar</span>
                    <i class="bi bi-arrow-left-right stat-icon text-warning"></i>
                </div>
            </div>
            
            <div class="col-md-3">
                <a href="/buku/tambah" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center rounded-4 shadow-sm border-0 btn-add-pulse">
                    <i class="bi bi-plus-circle-fill fs-2 mb-2"></i>
                    <span class="fw-bold">Tambah Buku</span>
                </a>
            </div>
        </div>

        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0">Data Pustaka Terbaru</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>Cover</th><th>Jurusan (Prodi)</th><th>Detail Buku</th><th class="text-center">Stok</th><th class="text-center">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($buku as $b): ?>
                        <tr>
                            <td><img src="/img/<?= $b['sampul'] ?>" class="img-cover" alt="book"></td>
                            <td>
                                <?php $map = ['1'=>['TI - S1','bg-primary'], '2'=>['SI - S1','bg-info'], '3'=>['TRPL - D4','bg-warning text-dark'], '4'=>['TK - D3','bg-secondary']]; 
                                $k = $map[$b['id_kategori']] ?? ['UMUM','bg-dark']; ?>
                                <span class="badge <?= $k[1] ?> rounded-pill px-3 fw-normal"><?= $k[0] ?></span>
                            </td>
                            <td><div class="fw-bold text-dark"><?= $b['judul'] ?></div><small class="text-muted"><i class="bi bi-pen me-1"></i><?= $b['pengarang'] ?></small></td>
                            <td class="text-center"><span class="fw-bold <?= $b['stok'] > 0 ? 'text-success' : 'text-danger' ?>"><?= $b['stok'] ?></span></td>
                            <td class="text-center">
                                <a href="/buku/edit/<?= $b['id_buku'] ?>" class="btn btn-light text-primary btn-sm rounded-circle shadow-sm mx-1"><i class="bi bi-pencil-square"></i></a>
                                <a href="/buku/delete/<?= $b['id_buku'] ?>" class="btn btn-light text-danger btn-sm rounded-circle shadow-sm mx-1" onclick="return confirm('Yakin hapus?')"><i class="bi bi-trash-fill"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="footer">&copy; 2026 Fakultas Ilmu Komputer - Universitas Duta Bangsa Surakarta</div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Peminjaman - Admin UDB</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: 260px; height: 100vh; background: #1e3a8a; 
            position: fixed; top: 0; left: 0; padding: 25px 15px; color: white; z-index: 100;
            display: flex; flex-direction: column;
        }
        .brand { 
            margin-bottom: 40px; display: flex; align-items: center; gap: 10px;
            color: white; text-decoration: none; padding-left: 5px;
        }
        .brand-logo { width: 45px; height: auto; }
        .brand-text { font-size: 1.2rem; font-weight: 800; letter-spacing: 0.5px; }

        .nav-link {
            color: rgba(255,255,255,0.8); padding: 12px 15px; border-radius: 10px; margin-bottom: 5px;
            text-decoration: none; display: flex; align-items: center; transition: 0.3s; font-weight: 500;
        }   
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.15); color: white; transform: translateX(5px); }
        .nav-link i { margin-right: 12px; font-size: 1.2rem; }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: 260px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 15px 25px; border-radius: 16px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        
        .table-card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        .table thead th { background: #F1F5F9; color: #475569; font-weight: 700; border: none; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        @media (max-width: 900px) {
            .sidebar { width: 70px; padding: 15px 10px; }
            .brand-text, .nav-link span { display: none; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>

   <nav class="sidebar">
        <a href="#" class="brand">
            <img src="/img/logo_udb.png" alt="Logo" class="brand-logo">
            <span class="brand-text">ADMIN UDB</span>
        </a>
        
        <a href="<?= base_url('dashboard') ?>" class="nav-link"><i class="bi bi-grid-fill"></i> <span>Dashboard</span></a>
        <a href="<?= base_url('buku/tambah') ?>" class="nav-link"><i class="bi bi-plus-square-fill"></i> <span>Input Buku</span></a>
        
        <a href="<?= base_url('data-user') ?>" class="nav-link"><i class="bi bi-people-fill"></i> <span>Data User</span></a>
        
        <a href="<?= base_url('admin/peminjaman') ?>" class="nav-link active"><i class="bi bi-journal-check"></i> <span>Data Peminjaman</span></a>
        
        <div style="margin-top: auto;">
            <a href="<?= base_url('logout') ?>" class="nav-link text-danger bg-white bg-opacity-10"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
        </div>
    </nav>

    <div class="main-content">
        <div class="header">
            <div>
                <h4 class="fw-bold m-0 text-dark">Daftar Transaksi Peminjaman</h4>
                <p class="text-muted m-0 small">Memantau buku yang sedang dipinjam mahasiswa.</p>
            </div>
            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="table-card">
            
            <?php if (session()->getFlashdata('msg')) : ?>
                <div class="alert alert-success rounded-pill px-4 alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('msg'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Buku</th>
            <th>Tenggat</th> <th>Status</th>
            <th>Denda</th> <th class="text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach($peminjaman as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $p['username'] ?></td>
            <td><?= $p['judul'] ?></td>
            
            <td>
                <?php 
                    $tgl_balik = strtotime($p['tgl_kembali']);
                    $sekarang = time();
                    // Kalau belum balik DAN udah lewat tanggal, warna merah
                    if($p['status'] == 'dipinjam' && $sekarang > $tgl_balik) {
                        echo '<span class="text-danger fw-bold">'.date('d/m/Y', $tgl_balik).' (Telat)</span>';
                    } else {
                        echo date('d/m/Y', $tgl_balik);
                    }
                ?>
            </td>

            <td>
                <?php if($p['status'] == 'dipinjam'): ?>
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                <?php elseif($p['status'] == 'hilang'): ?>
                    <span class="badge bg-danger">HILANG</span>
                <?php else: ?>
                    <span class="badge bg-success">Kembali</span>
                <?php endif; ?>
            </td>

            <td>
                <?php if($p['denda'] > 0): ?>
                    <span class="text-danger fw-bold">Rp <?= number_format($p['denda'], 0, ',', '.') ?></span>
                    <br><small class="text-muted"><?= $p['keterangan'] ?></small>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>

            <td class="text-center">
                <?php if($p['status'] == 'dipinjam'): ?>
                    <a href="/admin/peminjaman/selesai/<?= $p['id_pinjam'] ?>" 
                       class="btn btn-sm btn-success rounded-pill px-2 mb-1"
                       onclick="return confirm('Proses pengembalian buku?')">
                       <i class="bi bi-check-lg"></i> Kembali
                    </a>
                    
                    <a href="/admin/peminjaman/hilang/<?= $p['id_pinjam'] ?>" 
                       class="btn btn-sm btn-danger rounded-pill px-2 mb-1"
                       onclick="return confirm('Yakin buku ini HILANG? Denda 50k akan dicatat.')">
                       <i class="bi bi-x-circle"></i> Hilang
                    </a>
                <?php else: ?>
                    <i class="bi bi-lock-fill text-muted"></i> Selesai
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
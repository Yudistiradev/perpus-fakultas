<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Pinjam - PERPUS UDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; }
        .navbar { background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 12px 0; }
        .card-riwayat { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: 0.3s; background: white; }
        .card-riwayat:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .img-book { width: 80px; height: 110px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <nav class="navbar sticky-top mb-4">
        <div class="container">
            <a href="/home" class="text-decoration-none d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left-circle fs-4 text-primary"></i>
                <span class="fw-bold text-dark">Kembali ke Katalog</span>
            </a>
            <span class="fw-bold text-primary">RIWAYAT & DENDA</span>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0">Riwayat Peminjaman Kamu</h4>
            <div class="text-muted small">Total: <?= count($riwayat) ?> Transaksi</div>
        </div>

        <?php if(empty($riwayat)): ?>
            <div class="text-center py-5">
                <i class="bi bi-journal-x text-muted" style="font-size: 4rem; opacity: 0.2;"></i>
                <p class="text-muted mt-3">Kamu belum pernah meminjam buku apapun.</p>
                <a href="/home" class="btn btn-primary rounded-pill px-4">Pinjam Buku Sekarang</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($riwayat as $p): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card card-riwayat p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <img src="/img/<?= $p['sampul'] ?? 'default.jpg' ?>" class="img-book" 
                                 onerror="this.src='https://placehold.co/100x150?text=No+Cover'">
                            
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 200px;"><?= $p['judul'] ?></h6>
                                    
                                    <?php if($p['status'] == 'dipinjam'): ?>
                                        <span class="badge bg-warning text-dark rounded-pill">Dipinjam</span>
                                    <?php elseif($p['status'] == 'hilang'): ?>
                                        <span class="badge bg-danger rounded-pill">HILANG</span>
                                    <?php else: ?>
                                        <span class="badge bg-success rounded-pill">Selesai</span>
                                    <?php endif; ?>
                                </div>

                                <div class="small text-muted mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span><i class="bi bi-calendar4 me-1"></i> Pinjam:</span>
                                        <span class="fw-bold"><?= date('d M Y', strtotime($p['tgl_pinjam'])) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span><i class="bi bi-calendar-check me-1"></i> Wajib Kembali:</span>
                                      <span class="fw-bold text-danger">
    <?php 
        $tgl = strtotime($p['tgl_kembali']);
        // Kalau tahunnya 1970 (berarti data rusak/kosong), tampilin strip (-)
        if (date('Y', $tgl) == '1970') {
            echo "-"; 
        } else {
            echo date('d M Y', $tgl);
        }
    ?>
</span>
                                    </div>
                                </div>

                                <div class="bg-light rounded-3 p-2 small">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Status Denda:</span>
                                        <?php if($p['denda'] > 0): ?>
                                            <span class="text-danger fw-bold">Rp <?= number_format($p['denda'], 0, ',', '.') ?></span>
                                        <?php else: ?>
                                            <span class="text-success fw-bold">Aman (Rp 0)</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($p['denda'] > 0): ?>
                                        <div class="text-end text-danger fst-italic" style="font-size: 0.75rem;"><?= $p['keterangan'] ?></div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
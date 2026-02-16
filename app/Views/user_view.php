<!DOCTYPE html>
<html lang="id">
<head>
    <title>Digital Library FILKOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            color: #fff; padding: 100px 0 80px 0;
            border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .book-card {
            border: none; background: white; border-radius: 15px;
            overflow: hidden; transition: all 0.3s ease; height: 100%; position: relative;
        }
        .book-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(48, 43, 99, 0.2); }
        .book-img { height: 250px; width: 100%; object-fit: cover; }
        .tech-badge {
            position: absolute; top: 10px; right: 10px; z-index: 10;
            background: rgba(0, 0, 0, 0.85); color: #00d2ff;
            font-family: 'JetBrains Mono', monospace; font-size: 0.75rem;
            padding: 5px 10px; border-radius: 5px; border: 1px solid #00d2ff;
        }
        /* Style Tambahan Filter */
        .filter-btn {
            border: 1px solid rgba(255,255,255,0.3); color: white;
            background: rgba(255,255,255,0.1); border-radius: 8px;
            padding: 8px 20px; text-decoration: none; transition: 0.3s;
            font-family: 'JetBrains Mono', monospace; font-size: 0.9rem;
        }
        .filter-btn:hover, .filter-btn.active {
            background: #00d2ff; color: #0f0c29; border-color: #00d2ff; font-weight: bold;
        }
        .search-cyber {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(0,210,255,0.3);
            color: white; border-radius: 10px; padding: 12px 20px;
        }
        .search-cyber:focus {
            background: rgba(255,255,255,0.15); color: white; border-color: #00d2ff; box-shadow: 0 0 15px rgba(0,210,255,0.2);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: rgba(15, 12, 41, 0.95); backdrop-filter: blur(5px);">
        <div class="container">
            <a class="navbar-brand fw-bold font-monospace" href="<?= base_url('/home') ?>">
                <i class="bi bi-terminal-fill me-2 text-info"></i>FILKOM_LIB
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white-50 small font-monospace d-none d-md-block">USER: <?= session()->get('username') ?></span>
                <a href="/logout" class="btn btn-outline-danger btn-sm font-monospace">LOGOUT</a>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="fw-bold display-5 mb-2 font-monospace">
                <span style="color: #00d2ff;">&lt;</span>Digital Library<span style="color: #00d2ff;">/&gt;</span>
            </h1>
            <p class="lead mb-5 text-white-50">Referensi Mahasiswa Fakultas Ilmu Komputer</p>

            <div class="row justify-content-center g-3">
                <div class="col-md-6">
                    <form action="<?= base_url('/home') ?>" method="get" class="d-flex gap-2">
                        <input type="text" name="keyword" class="form-control search-cyber" placeholder="Search book title..." value="<?= $keyword ?? '' ?>">
                        <button class="btn btn-info px-4 fw-bold">GO</button>
                    </form>
                </div>
                <div class="col-12">
                  <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
    <?php $j_aktif = $jurusan ?? ''; ?>
    
    <a href="<?= base_url('/home') ?>" class="filter-btn <?= $j_aktif == '' ? 'active' : '' ?>">ALL</a>
    
    <a href="<?= base_url('/home?jurusan=1') ?>" class="filter-btn <?= $j_aktif == '1' ? 'active' : '' ?>">TI</a>
    
    <a href="<?= base_url('/home?jurusan=2') ?>" class="filter-btn <?= $j_aktif == '2' ? 'active' : '' ?>">SI</a>
    
    <a href="<?= base_url('/home?jurusan=3') ?>" class="filter-btn <?= $j_aktif == '3' ? 'active' : '' ?>">TRPL</a>
    
    <a href="<?= base_url('/home?jurusan=4') ?>" class="filter-btn <?= $j_aktif == '4' ? 'active' : '' ?>">TK</a>
</div>
                </div>
            </div>
        </div>
    </header>

    <div class="container" style="margin-top: -30px; position: relative; z-index: 5; padding-bottom: 50px;">
        <div class="row g-4">
            <?php if(empty($buku)): ?>
                <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm">
                    <p class="text-muted font-monospace">DATA_NOT_FOUND: Coba kategori lain.</p>
                </div>
            <?php else: ?>
                <?php foreach($buku as $b): ?>
                <?php 
                    $singkatan = ['1' => 'TI - S1', '2' => 'SI - S1', '3' => 'TRPL - D4', '4' => 'TK - D3'];
                    $label = $singkatan[$b['id_kategori']] ?? 'UMUM';
                ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="book-card shadow-sm">
                        <span class="tech-badge">&lt;<?= $label ?>&gt;</span>
                        <img src="/img/<?= $b['sampul'] ?>" class="book-img" alt="Cover" onerror="this.src='https://placehold.co/400x600?text=No+Cover'">
                        
                        <div class="p-3 d-flex flex-column" style="height: 180px;">
                            <h6 class="fw-bold mb-1 text-dark text-truncate"><?= $b['judul'] ?></h6>
                            <small class="text-muted mb-3 d-block font-monospace" style="font-size: 0.8rem;">
                                AUTHOR: <?= $b['pengarang'] ?>
                            </small>
                            
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if($b['stok'] > 0): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Ready</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">Empty</span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if($b['stok'] > 0): ?>
                                    <a href="<?= base_url('peminjaman/proses_pinjam/' . $b['id_buku']) ?>" 
                                       class="btn btn-sm btn-dark px-3 fw-bold" onclick="return confirm('Pinjam?')">BORROW</a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary px-3" disabled>OUT</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
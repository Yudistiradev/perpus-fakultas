<!DOCTYPE html>
<html lang="id">
<head>
    <title>Katalog Buku - UDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; }
        .navbar { background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 12px 0; }
        .brand-text { font-weight: 800; color: #1e3a8a; font-size: 1.3rem; text-decoration: none; }
        
        /* UPDATE PROFIL STYLE */
        .profile-trigger { cursor: pointer; padding: 5px 10px; border-radius: 50px; transition: 0.3s; }
        .profile-trigger:hover { background: #F1F5F9; }
        .profile-img { width: 42px; height: 42px; border-radius: 50%; border: 2px solid #fff; outline: 2px solid #e2e8f0; }
        
        .status-badge { background: #e0f2fe; color: #0369a1; font-size: 0.7rem; padding: 2px 8px; border-radius: 50px; font-weight: 700; }
        
        .dropdown-menu { border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); min-width: 250px; padding: 12px; }
        .dropdown-item { padding: 10px 15px; border-radius: 10px; font-size: 0.9rem; color: #475569; transition: 0.2s; margin-bottom: 2px; }
        .dropdown-item:hover { background-color: #f1f5f9; color: #1e3a8a; transform: translateX(5px); }
        .dropdown-item i { font-size: 1.1rem; margin-right: 10px; }

        /* KARTU BUKU */
        .book-card { border: none; border-radius: 16px; background: white; overflow: hidden; transition: 0.3s; height: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.02); position: relative; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); }
        .book-cover { height: 220px; object-fit: cover; width: 100%; background: #eee; }
        .badge-cat { position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); color: #1e3a8a; font-weight: 700; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px; z-index: 10; }
        
        /* TOMBOL & SEARCH */
        .btn-category { border-radius: 10px; font-weight: 600; padding: 8px 20px; transition: 0.3s; border: 1px solid #e2e8f0; background: white; color: #64748b; text-decoration: none; display: inline-block; }
        .btn-category:hover, .btn-category.active { background: #1e3a8a !important; color: white !important; border-color: #1e3a8a; }
        .search-box { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; display: flex; align-items: center; transition: 0.3s; }
        .search-box:focus-within { border-color: #1e3a8a; box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.05); }
        .search-box input { border: none; padding: 12px 15px; outline: none; width: 100%; font-size: 0.95rem; }
        
        /* FOOTER */
        .main-footer { background: #ffffff; border-top: 1px solid #e2e8f0; padding: 60px 0 30px; margin-top: 100px; }
        .footer-title { font-weight: 800; color: #1e3a8a; font-size: 1.2rem; margin-bottom: 20px; }
        .footer-link { color: #64748b; text-decoration: none; transition: 0.3s; display: block; margin-bottom: 10px; }
        .social-icon { width: 40px; height: 40px; background: #f1f5f9; color: #1e3a8a; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; margin-right: 10px; transition: 0.3s; text-decoration: none; }
        .social-icon:hover { background: #1e3a8a; color: white; transform: translateY(-3px); }
    </style>
</head>
<body>

    <?php if(session()->getFlashdata('msg')): ?>
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('msg') ?>', showConfirmButton: false, timer: 2000 });
        </script>
    <?php endif; ?>

    <nav class="navbar sticky-top">
        <div class="container">
            <a href="<?= base_url('/home') ?>" class="d-flex align-items-center text-decoration-none gap-2">
                <i class="bi bi-book-half text-primary fs-3"></i>
                <span class="brand-text">PERPUS UDB</span>
            </a>

            <div class="dropdown">
                <div class="profile-trigger d-flex align-items-center" data-bs-toggle="dropdown" style="cursor: pointer;">
                    <div class="text-end d-none d-md-block me-3">
                        <div class="fw-bold text-dark lh-1" style="font-size: 0.9rem;"><?= session()->get('username') ?? 'User' ?></div>
                        <span class="status-badge">Mahasiswa Aktif</span>
                    </div>
                    <div class="position-relative">
                        <img src="https://ui-avatars.com/api/?name=<?= session()->get('username') ?>&background=1e3a8a&color=fff" class="profile-img" alt="Profile">
                        <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle"></span>
                    </div>
                </div>
                
                <ul class="dropdown-menu dropdown-menu-end mt-3 shadow border-0">
                    <li class="px-3 py-3 border-bottom mb-2 bg-light rounded-4">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=<?= session()->get('username') ?>&background=1e3a8a&color=fff" class="rounded-circle" width="40" alt="">
                            <div class="overflow-hidden">
                                <h6 class="mb-0 fw-bold text-truncate" style="font-size: 0.9rem;"><?= session()->get('username') ?></h6>
                                <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;"><?= session()->get('email') ?></small>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= base_url('peminjaman/riwayat') ?>">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-history text-primary"></i>
                                <span>Riwayat Pinjam</span>
                                <?php 
                                    // Logika simpel hitung buku dipinjam (optional)
                                    $db = \Config\Database::connect();
                                    $count = $db->table('peminjaman')->where('id_user', session()->get('id_user'))->where('status', 'dipinjam')->countAllResults();
                                ?>
                                <span class="badge bg-primary rounded-pill ms-auto small"><?= $count ?></span>
                            </div>
                        </a>
                    </li>
                    <li>
    <a class="dropdown-item" href="<?= base_url('user/profil') ?>">
        <i class="bi bi-person-gear text-secondary"></i> Pengaturan Akun
    </a>
</li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger fw-bold" href="/logout">
                            <i class="bi bi-power"></i> Keluar Aplikasi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="p-4 mb-5 rounded-4 text-white d-flex align-items-center justify-content-between" style="background: linear-gradient(to right, #1e3a8a, #3b82f6);">
            <div>
                <h3 class="fw-bold mb-1">Halo, <?= session()->get('username') ?? 'Mahasiswa' ?>! 👋</h3>
                <p class="m-0 opacity-75">Silakan cari referensi buku untuk tugasmu di sini.</p>
            </div>
            <i class="bi bi-journal-album d-none d-md-block" style="font-size: 4rem; opacity: 0.2;"></i>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <h6 class="fw-bold mb-3 text-secondary small text-uppercase">Cari Judul atau Pengarang</h6>
                <form action="<?= base_url('/home') ?>" method="get">
                    <div class="search-box shadow-sm">
                        <i class="bi bi-search ms-3 text-muted"></i>
                        <input type="text" name="keyword" placeholder="Ketik kata kunci..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                        <button type="submit" class="btn btn-primary m-1 rounded-3 px-3">Cari</button>
                    </div>
                </form>
            </div>

            <div class="col-lg-7">
                <h6 class="fw-bold mb-3 text-secondary small text-uppercase">Filter Berdasarkan Jurusan</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <?php $current_j = $jurusan ?? ''; ?>
                    <a href="<?= base_url('/home') ?>" class="btn-category <?= ($current_j == '') ? 'active' : '' ?>">Semua</a>
                    <a href="<?= base_url('/home?jurusan=1') ?>" class="btn-category <?= ($current_j == '1') ? 'active' : '' ?>">TI</a>
                    <a href="<?= base_url('/home?jurusan=2') ?>" class="btn-category <?= ($current_j == '2') ? 'active' : '' ?>">SI</a>
                    <a href="<?= base_url('/home?jurusan=3') ?>" class="btn-category <?= ($current_j == '3') ? 'active' : '' ?>">TRPL</a>
                    <a href="<?= base_url('/home?jurusan=4') ?>" class="btn-category <?= ($current_j == '4') ? 'active' : '' ?>">TK</a>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-4 text-dark border-start border-4 border-primary ps-3">Katalog Buku Terbaru</h5>

        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            <?php if(empty($buku)): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-emoji-frown text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Buku tidak ditemukan.</p>
                </div>
            <?php else: ?>
                <?php foreach($buku as $b): ?>
                <div class="col">
                    <div class="book-card">
                        <?php 
                            $jurusan_map = ['1'=>'TI', '2'=>'SI', '3'=>'TRPL', '4'=>'TK'];
                            $label = $jurusan_map[$b['id_kategori']] ?? 'UMUM';
                        ?>
                        <span class="badge-cat"><?= $label ?></span>
                        <img src="/img/<?= $b['sampul'] ?>" class="book-cover" alt="Cover" onerror="this.src='https://placehold.co/400x600?text=No+Cover'">
                        <div class="p-3">
                            <small class="text-muted"><?= $b['pengarang'] ?></small>
                            <h6 class="fw-bold text-dark mb-3 text-truncate" title="<?= $b['judul'] ?>"><?= $b['judul'] ?></h6>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold <?= $b['stok'] > 0 ? 'text-success' : 'text-danger' ?> small">Stok: <?= $b['stok'] ?></span>
                                <?php if($b['stok'] > 0): ?>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalPinjam<?= $b['id_buku'] ?>">Pinjam</button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary rounded-pill px-3" disabled>Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalPinjam<?= $b['id_buku'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i>Konfirmasi Pinjam</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="<?= base_url('peminjaman/proses_pinjam/' . $b['id_buku']) ?>" method="get">
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="small text-muted mb-1">Buku yang dipilih:</label>
                                        <h6 class="fw-bold text-primary"><?= $b['judul'] ?></h6>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold mb-1 small">Masukkan NIM Anda</label>
                                        <input type="text" name="nim" class="form-control" placeholder="Contoh: 210103001" required>
                                    </div>
                                    <div class="mb-0">
                                        <label class="fw-bold mb-1 small">Durasi Pinjam</label>
                                        <select name="lama_pinjam" class="form-select">
                                            <option value="7">7 Hari</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 p-4 pt-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">Pinjam Sekarang</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <footer class="main-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-book-half text-primary fs-3"></i>
                        <span class="brand-text">PERPUS UDB</span>
                    </div>
                    <p class="text-muted small">Pusat referensi digital Universitas Duta Bangsa Surakarta. Mendukung riset dan pendidikan mahasiswa melalui akses literatur berkualitas.</p>
                    <div class="mt-4">
                        <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1">
                    <h6 class="footer-title">Navigasi</h6>
                    <a href="<?= base_url('/home') ?>" class="footer-link small">Katalog Utama</a>
                    <a href="<?= base_url('peminjaman/riwayat') ?>" class="footer-link small">Status Pinjam</a>
                    <a href="#" class="footer-link small">E-Library</a>
                </div>
                <div class="col-lg-5">
                    <h6 class="footer-title">Layanan Mahasiswa</h6>
                    <div class="d-flex gap-3 mb-3 small text-muted">
                        <i class="bi bi-geo-alt text-primary fs-5"></i>
                        <span>Jl. Bhayangkara No.55, Kota Surakarta, Jawa Tengah</span>
                    </div>
                    <div class="d-flex gap-3 small text-muted">
                        <i class="bi bi-envelope text-primary fs-5"></i>
                        <span>perpustakaan@udb.ac.id</span>
                    </div>
                </div>
            </div>
            <hr class="my-5 opacity-50">
            <p class="text-center small text-muted mb-0">&copy; 2026 Universitas Duta Bangsa. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
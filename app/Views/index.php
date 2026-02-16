<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin FILKOM UDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
        .navbar-custom { background: linear-gradient(90deg, #0f0c29 0%, #302b63 100%); }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table-custom thead { background-color: #302b63; color: white; }
        .img-book { width: 45px; height: 60px; object-fit: cover; border-radius: 6px; }
        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold font-monospace" href="#">
                <i class="bi bi-motherboard-fill me-2"></i>ADMIN FILKOM
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 d-none d-md-block">Halo, Admin</span>
                <a href="/logout" class="btn btn-outline-light btn-sm rounded-pill">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Manajemen Koleksi</h3>
                <p class="text-muted small">Database Buku Per Program Studi</p>
            </div>
            <a href="/buku/tambah" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Buku
            </a>
        </div>

        <div class="card card-custom p-4 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-custom">
                    <thead class="text-center">
                        <tr>
                            <th>Sampul</th>
                            <th>Program Studi</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Stok</th>
                            <th>Aksi</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach($buku as $b): ?>
                        <tr>
                            <td class="text-center">
                                <img src="/img/<?= $b['sampul'] ?>" class="img-book shadow-sm" alt="cover">
                            </td>
                            <td class="text-center">
                                <?php 
                                    $prodi = [
                                        '1' => 'Teknik Informatika (S1)',
                                        '2' => 'Sistem Informasi (S1)',
                                        '3' => 'Rekayasa Perangkat Lunak (D4)',
                                        '4' => 'Teknik Komputer (D3)'
                                    ];
                                    $nama_prodi = isset($prodi[$b['id_kategori']]) ? $prodi[$b['id_kategori']] : 'Umum';
                                ?>
                                <span class="badge bg-info bg-opacity-10 text-primary border border-info px-3 rounded-pill">
                                    <?= $nama_prodi ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark"><?= $b['judul'] ?></td>
                            <td class="text-secondary small"><?= $b['pengarang'] ?></td>
                            <td class="text-center">
                                <span class="badge <?= $b['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $b['stok'] ?>
                                </span>
                            </td>
                            
                            <td class="text-center">
                                <a href="#" class="btn btn-warning btn-action text-white shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="#" class="btn btn-danger btn-action text-white shadow-sm" title="Hapus" onclick="return confirm('Yakin mau hapus buku ini?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
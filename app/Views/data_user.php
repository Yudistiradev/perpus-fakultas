<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data User - Admin UDB</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px; height: 100vh; background: #1e3a8a; 
            position: fixed; top: 0; left: 0; padding: 25px 15px; color: white; z-index: 100;
            display: flex; flex-direction: column;
        }
        
        .brand { 
            margin-bottom: 40px; display: flex; align-items: center; gap: 10px;
            color: white; text-decoration: none; padding-left: 5px;
        }
        .brand-logo { 
            width: 40px; height: auto; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2)); 
        }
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
        
        <a href="/dashboard" class="nav-link"><i class="bi bi-grid-fill"></i> <span>Dashboard</span></a>
        <a href="/buku/tambah" class="nav-link"><i class="bi bi-plus-square-fill"></i> <span>Input Buku</span></a>
        
        <a href="/data-user" class="nav-link active"><i class="bi bi-people-fill"></i> <span>Data User</span></a>
        
        <a href="/admin/peminjaman" class="nav-link"><i class="bi bi-journal-check"></i> <span>Data Peminjaman</span></a>
        
        <div style="margin-top: auto;"><a href="/logout" class="nav-link text-danger bg-white bg-opacity-10"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a></div>
    </nav>

    <div class="main-content">
        <div class="header">
            <div>
                <h4 class="fw-bold m-0 text-dark">Data Pengguna</h4>
                <p class="text-muted m-0 small">Kelola data admin & mahasiswa.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;"><i class="bi bi-person-fill"></i></div>
            </div>
        </div>

        <div class="table-card">
            <h5 class="fw-bold mb-4" style="color: #1e3a8a;">Daftar Pengguna / Mahasiswa</h5>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($users as $u): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= $u['username'] ?></td>
                            
                            <td>
                                <?php if($u['username'] == 'admin' || $u['username'] == 'admin2' || str_contains(strtolower($u['username']), 'admin')): ?>
                                    <span class="badge bg-info text-dark">admin</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">mahasiswa</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center">
                                <a href="/user/delete/<?= $u['id_user'] ?>" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Hapus user ini?')">
                                    Hapus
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
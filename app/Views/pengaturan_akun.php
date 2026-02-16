<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengaturan Akun - PERPUS UDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background-color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; }
        .btn-update { border-radius: 12px; padding: 12px; font-weight: 700; }
        .profile-header-bg { background: linear-gradient(to right, #1e3a8a, #3b82f6); height: 150px; border-radius: 20px 20px 0 0; }
        .avatar-wrapper { margin-top: -60px; margin-bottom: 20px; }
        .avatar-big { width: 120px; height: 120px; border-radius: 50%; border: 5px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="<?= base_url('/home') ?>" class="btn btn-link text-decoration-none text-dark mb-4 p-0">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
            </a>

            <div class="card overflow-hidden">
                <div class="profile-header-bg"></div>
                <div class="card-body p-4 text-center">
                    <div class="avatar-wrapper">
                        <img src="https://ui-avatars.com/api/?name=<?= session()->get('username') ?>&background=1e3a8a&color=fff&size=128" class="avatar-big shadow" alt="User">
                    </div>
                    <h4 class="fw-bold mb-1"><?= session()->get('username') ?></h4>
                    <p class="text-muted small">Mahasiswa Universitas Duta Bangsa</p>
                </div>

                <div class="card-body p-4 border-top">
                    <form action="<?= base_url('user/update_profil') ?>" method="post">
                        <h6 class="fw-bold mb-4 text-primary text-uppercase" style="letter-spacing: 1px;">Informasi Pribadi</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small fw-bold mb-2">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small fw-bold mb-2">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <h6 class="fw-bold mb-4 text-danger text-uppercase" style="letter-spacing: 1px;">Keamanan Password</h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="small fw-bold mb-2">Password Baru (Kosongkan jika tidak diganti)</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-update shadow">
                                <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <p class="text-center mt-4 text-muted small">&copy; 2026 PERPUS UDB. Keamanan data akun Anda terjamin.</p>
        </div>
    </div>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit User - Admin UDB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; }
        .card-custom { border: none; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); background: #fff; }
        .btn-simpan { background-color: #1e3a8a; border: none; }
        .btn-simpan:hover { background-color: #152c69; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">

    <div class="card card-custom w-100" style="max-width: 500px;">
        <div class="card-body p-5">
            <h4 class="fw-bold text-dark mb-4">Edit Data User</h4>
            
            <form action="/user/update/<?= $user['id_user'] ?>" method="post">
                
                <div class="mb-3">
                    <label class="fw-bold small mb-1 text-muted">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold small mb-1 text-muted">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>">
                </div>

                <div class="mb-4 bg-light p-3 rounded border">
                    <label class="fw-bold small mb-1 text-danger">Ganti Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password Baru...">
                    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">*Biarkan kosong jika tidak ingin mengganti password.</small>
                </div>

                <div class="d-flex gap-2">
                    <a href="/data-user" class="btn btn-light w-50 fw-bold">Batal</a>
                    <button type="submit" class="btn btn-primary btn-simpan w-50 fw-bold text-white">Simpan</button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
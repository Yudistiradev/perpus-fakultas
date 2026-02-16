<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Buku</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { background: #F1F5F9; font-family: 'Plus Jakarta Sans', sans-serif; } .card-custom { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); } .btn-blue { background: #1e3a8a; color: white; }</style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="card card-custom w-100" style="max-width: 600px;">
        <div class="card-body p-5">
            <h4 class="fw-bold text-dark mb-4">Edit Data Buku</h4>
            <form action="/buku/update/<?= $buku['id_buku'] ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="sampulLama" value="<?= $buku['sampul'] ?>">
                <div class="mb-3"><label class="fw-bold small mb-1">Judul Buku</label><input type="text" name="judul" class="form-control" value="<?= $buku['judul'] ?>" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="fw-bold small mb-1">Pengarang</label><input type="text" name="pengarang" class="form-control" value="<?= $buku['pengarang'] ?>" required></div>
                    <div class="col-md-6 mb-3"><label class="fw-bold small mb-1">Penerbit</label><input type="text" name="penerbit" class="form-control" value="<?= $buku['penerbit'] ?>" required></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="fw-bold small mb-1">Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-control" value="<?= $buku['tahun_terbit'] ?>" required></div>
                    <div class="col-md-6 mb-3"><label class="fw-bold small mb-1">Stok Buku</label><input type="number" name="stok" class="form-control" value="<?= $buku['stok'] ?>" required></div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold small mb-1">Jurusan</label>
                    <select name="id_kategori" class="form-select">
                        <option value="1" <?= ($buku['id_kategori'] == 1) ? 'selected' : '' ?>>TI - S1</option>
                        <option value="2" <?= ($buku['id_kategori'] == 2) ? 'selected' : '' ?>>SI - S1</option>
                        <option value="3" <?= ($buku['id_kategori'] == 3) ? 'selected' : '' ?>>TRPL - D4</option>
                        <option value="4" <?= ($buku['id_kategori'] == 4) ? 'selected' : '' ?>>TK - D3</option>
                    </select>
                </div>
                <div class="mb-4 bg-light p-3 rounded border">
                    <label class="fw-bold small mb-2 d-block">Ganti Sampul</label>
                    <div class="d-flex align-items-center gap-3">
                        <img src="/img/<?= $buku['sampul'] ?>" class="rounded" width="50">
                        <input type="file" name="sampul" class="form-control">
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="/dashboard" class="btn btn-light w-50 fw-bold">Batal</a>
                    <button type="submit" class="btn btn-blue w-50 fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
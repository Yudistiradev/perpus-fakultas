<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Fakultas - UAS Web 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <header class="bg-primary text-white p-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="/path-ke-logo-udb.png" alt="Logo UDB" width="50" class="me-3">
                <h1 class="h3 mb-0">Perpustakaan Fakultas - UDB</h1> [cite: 33]
            </div>
            <div><small>Halo, Admin</small></div>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <div class="navbar-nav">
                <a class="nav-link" href="#">Home</a> [cite: 40]
                <a class="nav-link" href="#">Data Buku</a>
                <a class="nav-link" href="#">Peminjaman</a>
            </div>
        </div>
    </nav>

    <main class="container my-5" style="min-height: 400px;">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-light text-center p-3 border-top">
        <div class="container">
            <p class="mb-0">&copy; 2026 Universitas Duta Bangsa Surakarta. [cite: 88]</p>
            <small>UAS Pemrograman Web 2 - Dosen: Moh. Muhtarom, SE, S.Kom, M.Kom</small> 
        </div>
    </footer>

</body>
</html>
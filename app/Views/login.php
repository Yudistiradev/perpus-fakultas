<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login E-Library FILKOM</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #F0F4F8;
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            perspective: 1500px; /* 3D SPACE */
        }

        /* ANIMASI FLIP MASUK */
        @keyframes flipIn {
            0% { opacity: 0; transform: rotateY(-90deg) scale(0.8); }
            100% { opacity: 1; transform: rotateY(0deg) scale(1); }
        }

        .login-card {
            background: #ffffff;
            width: 950px;
            max-width: 95%;
            height: 600px;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.15);
            display: flex;
            overflow: hidden;
            position: relative;
            animation: flipIn 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            transform-style: preserve-3d;
        }

        /* --- KIRI: AREA GAMBAR --- */
        .art-panel {
            flex: 1.1;
            background: linear-gradient(160deg, #E0F2FE 0%, #BAE6FD 100%);
            position: relative;
            display: flex; justify-content: center; align-items: flex-end;
            padding-bottom: 30px; overflow: hidden;
        }

        /* LOGO KAMPUS (UPDATE NAMA FILE DISINI) */
        .campus-logo {
            position: absolute; top: 60px; width: 140px; height: auto; z-index: 10;
            filter: drop-shadow(0 10px 15px rgba(56, 189, 248, 0.3));
            animation: floatLogo 4s ease-in-out infinite;
        }
        @keyframes floatLogo { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }

        /* KARAKTER BLUE SQUAD */
        .char { position: absolute; border-radius: 60px 60px 0 0; transition: transform 0.1s ease-out; }
        .eye {
            background: white; border-radius: 50%; position: absolute; overflow: hidden; height: 32px; width: 32px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .pupil {
            background: #0F172A; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 45%; height: 45%;
        }
        .is-sleeping .eye { height: 4px !important; margin-top: 14px; border-radius: 2px; width: 32px !important; }

        /* Posisi Karakter */
        .char-1 { width: 110px; height: 260px; background: #1e3a8a; left: 18%; bottom: -40px; z-index: 2; }
        .char-1 .eye { width: 28px; height: 28px; top: 60px; } .char-1 .eye.left { left: 22px; } .char-1 .eye.right { right: 22px; }

        .char-2 { width: 130px; height: 190px; background: #2563eb; left: 40%; bottom: -40px; z-index: 3; border-radius: 30px 30px 0 0; }
        .char-2 .eye { width: 34px; height: 34px; top: 55px; } .char-2 .eye.left { left: 28px; } .char-2 .eye.right { right: 28px; }

        .char-3 { width: 200px; height: 140px; background: #60a5fa; left: 5%; bottom: -50px; z-index: 4; border-radius: 100px 100px 0 0; }
        .char-3 .eye { width: 26px; height: 26px; top: 45px; } .char-3 .eye.left { left: 55px; } .char-3 .eye.right { right: 55px; }

        .char-4 { width: 80px; height: 150px; background: #0e7490; right: 10%; bottom: -30px; z-index: 5; border-radius: 40px 40px 0 0; }
        .char-4 .eye { width: 20px; height: 20px; top: 40px; } .char-4 .eye.left { left: 18px; } .char-4 .eye.right { right: 18px; }

        /* --- KANAN: FORM --- */
        .form-panel {
            flex: 1; padding: 60px; display: flex; flex-direction: column; justify-content: center; background: white; z-index: 20;
        }
        .welcome-title { font-size: 2rem; font-weight: 800; color: #1e3a8a; margin-bottom: 5px; letter-spacing: -0.5px; }
        .welcome-sub { color: #64748b; margin-bottom: 30px; font-weight: 500; }
        .form-label { font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 8px; display: block; }
        .form-control {
            background: #F8FAFC; border: 2px solid #E2E8F0; padding: 14px; border-radius: 14px; width: 100%; font-size: 1rem; color: #334155; transition: all 0.3s;
        }
        .form-control:focus { background: #fff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); outline: none; }
        .btn-login {
            background: #1e3a8a; color: white; padding: 16px; border-radius: 14px; width: 100%; font-weight: 700; border: none; font-size: 1rem; margin-top: 10px; transition: all 0.3s;
        }
        .btn-login:hover { transform: translateY(-3px); background: #172554; }
        
        .register-link { margin-top: 20px; text-align: center; font-size: 0.9rem; color: #64748b; }
        .register-link a { color: #2563eb; text-decoration: none; font-weight: 700; }
        .register-link a:hover { text-decoration: underline; }

        @media (max-width: 900px) { .art-panel { display: none; } .login-card { width: 100%; height: 100%; border-radius: 0; animation: none; } }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="art-panel" id="artPanel">
            <img src="/img/logo_udb.png" alt="Logo UDB" class="campus-logo">
            <div class="char char-3" data-speed="1.5"><div class="eye left"><div class="pupil"></div></div><div class="eye right"><div class="pupil"></div></div></div>
            <div class="char char-1" data-speed="0.5"><div class="eye left"><div class="pupil"></div></div><div class="eye right"><div class="pupil"></div></div></div>
            <div class="char char-2" data-speed="1"><div class="eye left"><div class="pupil"></div></div><div class="eye right"><div class="pupil"></div></div></div>
            <div class="char char-4" data-speed="2"><div class="eye left"><div class="pupil"></div></div><div class="eye right"><div class="pupil"></div></div></div>
        </div>

        <div class="form-panel">
            <h1 class="welcome-title">  PERPUSTAKAAN </h1>
            <h1 class="welcome-title">  FAKULTAS ILMU KOMPUTER </h1>
            <p class="welcome-sub">Silakan login untuk akses perpustakaan.</p>

           <?php if(session()->getFlashdata('msg')):?>
                <?php 
                    $pesan = session()->getFlashdata('msg');
                
                    $warna_alert = (stripos($pesan, 'berhasil') !== false || stripos($pesan, 'selamat') !== false) 
                                   ? 'alert-success' 
                                   : 'alert-danger';
                ?>
                <div class="alert <?= $warna_alert ?> py-2 small border-0 rounded-3 mb-3">
                    <?= $pesan ?>
                </div>
            <?php endif;?>

            <form action="/auth/login" method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="******" required>
                </div>
                <button type="submit" class="btn-login">MASUK SEKARANG</button>
            </form>

            <div class="register-link">
                Belum punya akun? <a href="/register">Daftar</a>
            </div>
            
            <div style="margin-top: 30px; font-size: 0.8rem; color: #cbd5e1; text-align: center;">
                &copy; 2026 Universitas Duta Bangsa
            </div>
        </div>
    </div>

    <script>
        const chars = document.querySelectorAll('.char');
        const pupils = document.querySelectorAll('.pupil');
        const passwordInput = document.getElementById('password');

        document.addEventListener('mousemove', (e) => {
            if (document.activeElement === passwordInput) return;
            const xMouse = e.clientX; const yMouse = e.clientY;
            chars.forEach(char => {
                const speed = char.getAttribute('data-speed');
                const x = (window.innerWidth - xMouse * speed) / 100;
                const y = (window.innerHeight - yMouse * speed) / 100;
                char.style.transform = `translate(${x}px, ${y}px)`;
            });
            pupils.forEach((pupil) => {
                const rect = pupil.parentElement.getBoundingClientRect();
                const angle = Math.atan2(yMouse - (rect.top + rect.height/2), xMouse - (rect.left + rect.width/2));
                const dist = Math.min(rect.width/4, Math.hypot(xMouse - (rect.left + rect.width/2), yMouse - (rect.top + rect.height/2))/12);
                pupil.style.transform = `translate(calc(-50% + ${Math.cos(angle)*dist}px), calc(-50% + ${Math.sin(angle)*dist}px))`;
            });
        });
        passwordInput.addEventListener('focus', () => { chars.forEach(char => char.classList.add('is-sleeping')); });
        passwordInput.addEventListener('blur', () => { chars.forEach(char => char.classList.remove('is-sleeping')); pupils.forEach(p => p.style.transform = 'translate(-50%, -50%)'); });
    </script>
</body>
</html>
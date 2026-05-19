<?php
session_start();
if(!isset($_SESSION['status'])){
    header('location:index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data - Premium Comic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Montserrat:wght@700;900&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #00f3ff; /* Cyan terang */
            /* Background Action Lines Radial */
            background-image: repeating-conic-gradient(from 0deg, transparent 0deg 15deg, rgba(0,0,0,0.1) 15deg 30deg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            overflow-x: hidden;
        }

        .comic-card {
            background: #fff;
            border: 6px solid #000;
            padding: 40px;
            position: relative;
            transform: rotate(-2deg); /* Miring ke kiri sedikit */
            box-shadow: -15px 15px 0px #ff2a2a, -25px 25px 0px #000; /* Shadow Merah & Hitam */
            margin-top: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        .comic-card:hover { transform: rotate(0deg); }

        .sticker-new {
            position: absolute;
            top: -30px; right: -25px;
            background: #ff2a2a;
            color: #fff;
            font-family: 'Bangers', cursive;
            font-size: 2.2rem;
            padding: 20px 10px;
            border: 4px solid #000;
            border-radius: 50%;
            transform: rotate(15deg);
            box-shadow: inset -5px -5px 0px rgba(0,0,0,0.3), 5px 5px 0px #000;
            animation: pulse 1s infinite alternate;
            z-index: 10;
        }
        @keyframes pulse { 100% { transform: rotate(25deg) scale(1.1); } }

        .title-tambah { 
            font-family: 'Bangers', cursive; 
            font-size: 3.5rem; 
            color: #000; 
            text-shadow: 3px 3px 0 #ffeb3b;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .subtitle { background: #000; color: #00f3ff; padding: 5px 10px; display: inline-block; font-weight: 900; transform: skew(-10deg); margin-bottom: 30px; }

        .form-label { font-weight: 900; text-transform: uppercase; font-size: 1.1rem; }
        
        .form-control {
            border-radius: 0; border: 4px solid #000; padding: 12px;
            font-weight: 700; box-shadow: 5px 5px 0px #000;
            transition: all 0.2s; background: #fff;
        }
        .form-control:focus { outline: none; box-shadow: 8px 8px 0px #000; background: #e0f7fa; transform: translate(-2px, -2px); }

        .btn-submit {
            font-family: 'Bangers', cursive; font-size: 1.8rem; letter-spacing: 3px;
            background-color: #ffeb3b; color: #000; text-transform: uppercase;
            border-radius: 0; padding: 12px 20px; border: 5px solid #000;
            box-shadow: 6px 6px 0px #000; width: 100%; transition: 0.1s;
        }
        .btn-submit:active { transform: translate(5px, 5px); box-shadow: 0 0 0 #000; background-color: #ff2a2a; color: #fff; }

        .back-link { font-family: 'Bangers', cursive; font-size: 1.2rem; text-decoration: none; color: #000; background: #fff; border: 3px solid #000; padding: 5px 15px; box-shadow: 3px 3px 0 #000; display: inline-block; }
        .back-link:hover { background: #00f3ff; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="comic-card">
                <div class="sticker-new">NEW!</div>
                
                <div class="text-center">
                    <h3 class="title-tambah">Tambah Penghuni</h3>
                    <div class="subtitle">INPUT DATA TO DATABASE</div>
                </div>
                
                <form action="../proses/prosesTambah.php" method="post">
                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="IDENTITAS BARU..." required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="LOKASI BASECAMP..." required></textarea>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="SECRET KEY..." required>
                    </div>
                    
                    <div class="d-grid mb-4">
                        <button type="submit" name="simpan" class="btn btn-submit">BOOM! SIMPAN DATA</button>
                    </div>
                </form>
                
                <div class="text-center">
                    <a href="../userpage.php" class="back-link">⬅ BACK TO BASE</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
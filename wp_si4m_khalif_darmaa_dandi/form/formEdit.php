<?php
session_start();
if(!isset($_SESSION['status'])){
    header('location:index.php');
    exit;
}

include "../connect.php";
$id = $_GET['id'];
$sql = "SELECT * FROM tb_user where id = '$id'";
$result = $getConnect->query($sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Premium Comic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Montserrat:wght@700;900&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #ff00ea; /* Magenta Neon */
            background-image: radial-gradient(#000 15%, transparent 16%), radial-gradient(#000 15%, transparent 16%);
            background-size: 40px 40px;
            background-position: 0 0, 20px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            overflow-x: hidden;
        }

        .comic-card {
            background: #fff;
            border: 6px solid #000;
            padding: 35px;
            position: relative;
            transform: rotate(2deg); /* Miring ke kanan sedikit */
            box-shadow: 15px 15px 0px #00f3ff, 25px 25px 0px #000; /* Shadow Cyan & Hitam bertumpuk */
            margin-top: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        .comic-card:hover { transform: rotate(0deg); }

        .sticker-edit {
            position: absolute;
            top: -40px; left: -30px;
            background: #ffeb3b;
            color: #000;
            font-family: 'Bangers', cursive;
            font-size: 2rem;
            padding: 15px;
            border: 4px solid #000;
            clip-path: polygon(10% 0, 100% 10%, 90% 100%, 0 90%);
            transform: rotate(-15deg);
            box-shadow: 5px 5px 0px #000;
            animation: shake 2s infinite;
        }
        @keyframes shake { 0%, 100% { transform: rotate(-15deg); } 50% { transform: rotate(-5deg) scale(1.05); } }

        .title-edit { 
            font-family: 'Bangers', cursive; 
            font-size: 3.5rem; 
            color: #000; 
            text-shadow: 3px 3px 0 #00f3ff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .form-label { font-weight: 900; text-transform: uppercase; font-size: 1.1rem; border-bottom: 3px solid #000; display: inline-block; padding-bottom: 2px; }
        
        .form-control {
            border-radius: 0;
            border: 4px solid #000;
            padding: 12px;
            font-weight: 700;
            box-shadow: 5px 5px 0px #000;
            transition: all 0.2s;
            background: #fff;
        }
        .form-control:focus { outline: none; box-shadow: 8px 8px 0px #000; background: #ffeb3b; transform: translate(-2px, -2px); }

        .btn-update {
            font-family: 'Bangers', cursive; font-size: 1.5rem; letter-spacing: 2px;
            background-color: #00f3ff; color: #000; text-transform: uppercase;
            border-radius: 0; padding: 12px 20px; border: 5px solid #000;
            box-shadow: 6px 6px 0px #000; width: 100%; transition: 0.1s;
        }
        .btn-update:active { transform: translate(5px, 5px); box-shadow: 0 0 0 #000; background-color: #ffeb3b; }

        .info-text { font-size: 0.85rem; font-weight: 900; background: #000; color: #ffeb3b; padding: 2px 8px; display: inline-block; transform: skew(-10deg); margin-top: 5px; }
        
        .back-link { font-family: 'Bangers', cursive; font-size: 1.2rem; text-decoration: none; color: #000; background: #fff; border: 3px solid #000; padding: 5px 15px; box-shadow: 3px 3px 0 #000; display: inline-block; }
        .back-link:hover { background: #ff00ea; color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="comic-card">
                <div class="sticker-edit">EDIT MODE!</div>
                <div class="text-center">
                    <h4 class="title-edit">Update Data</h4>
                </div>
                
                <form action="../proses/prosesUpdate.php" method="post">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    
                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" required><?= $data['alamat'] ?></textarea>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" value="<?= $data['kontak'] ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="<?= $data['username'] ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                        <span class="info-text">WARNING: Kosongkan jika tidak diubah!</span>
                    </div>
                    
                    <button type="submit" name="update" class="btn btn-update mb-4">⚡ OVERRIDE DATA ⚡</button>
                    
                    <div class="text-center">
                        <a href="../userpage.php" class="back-link">⬅ ABORT & RETURN</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
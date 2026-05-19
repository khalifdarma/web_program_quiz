<?php
session_start();
if(!isset($_SESSION['status'])){
    header('location:../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Matakuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Montserrat:wght@700;900&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #ffeb3b;
            background-image: repeating-conic-gradient(from 0deg, transparent 0deg 15deg, rgba(0,0,0,0.08) 15deg 30deg);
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
            transform: rotate(-2deg);
            box-shadow: -15px 15px 0px #00f3ff, -25px 25px 0px #000;
            margin-top: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        .comic-card:hover { transform: rotate(0deg); }

        .sticker-new {
            position: absolute;
            top: -30px; right: -25px;
            background: #00f3ff;
            color: #000;
            font-family: 'Bangers', cursive;
            font-size: 2rem;
            padding: 18px 10px;
            border: 4px solid #000;
            border-radius: 50%;
            transform: rotate(15deg);
            box-shadow: inset -4px -4px 0px rgba(0,0,0,0.2), 5px 5px 0px #000;
            animation: pulse 1s infinite alternate;
            z-index: 10;
        }
        @keyframes pulse { 100% { transform: rotate(25deg) scale(1.1); } }

        .title-tambah {
            font-family: 'Bangers', cursive;
            font-size: 3.5rem;
            color: #000;
            text-shadow: 3px 3px 0 #00f3ff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        .subtitle { background: #000; color: #ffeb3b; padding: 5px 10px; display: inline-block; font-weight: 900; transform: skew(-10deg); margin-bottom: 30px; }

        .form-label { font-weight: 900; text-transform: uppercase; font-size: 1rem; }

        .form-control, .form-select {
            border-radius: 0; border: 4px solid #000; padding: 12px;
            font-weight: 700; box-shadow: 5px 5px 0px #000;
            transition: all 0.2s; background: #fff;
        }
        .form-control:focus, .form-select:focus {
            outline: none; box-shadow: 8px 8px 0px #000;
            background: #e0f7fa; transform: translate(-2px, -2px);
            border-color: #000;
        }

        .btn-submit {
            font-family: 'Bangers', cursive; font-size: 1.8rem; letter-spacing: 3px;
            background-color: #00f3ff; color: #000; text-transform: uppercase;
            border-radius: 0; padding: 12px 20px; border: 5px solid #000;
            box-shadow: 6px 6px 0px #000; width: 100%; transition: 0.1s;
        }
        .btn-submit:active { transform: translate(5px, 5px); box-shadow: 0 0 0 #000; background-color: #ffeb3b; }

        .back-link { font-family: 'Bangers', cursive; font-size: 1.2rem; text-decoration: none; color: #000; background: #fff; border: 3px solid #000; padding: 5px 15px; box-shadow: 3px 3px 0 #000; display: inline-block; }
        .back-link:hover { background: #ffeb3b; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="comic-card">
                <div class="sticker-new">NEW!</div>

                <div class="text-center">
                    <h3 class="title-tambah">Tambah Matakuliah</h3>
                    <div class="subtitle">INPUT DATA TO 26_MATAKULIAH</div>
                </div>

                <form action="../proses/prosesTambahMatakuliah.php" method="post">
                    <div class="mb-4">
                        <label class="form-label">Kode Matakuliah</label>
                        <input type="text" name="kode_matakuliah" class="form-control" placeholder="Contoh: SI301" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Nama Matakuliah</label>
                        <input type="text" name="nama_matakuliah" class="form-control" placeholder="Nama mata kuliah..." required>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label">SKS</label>
                            <select name="sks" class="form-select" required>
                                <option value="">-- Pilih SKS --</option>
                                <option value="1">1 SKS</option>
                                <option value="2">2 SKS</option>
                                <option value="3">3 SKS</option>
                                <option value="4">4 SKS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-select" required>
                                <option value="">-- Pilih Semester --</option>
                                <?php for($i=1; $i<=8; $i++): ?>
                                <option value="<?= $i ?>">Semester <?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" name="simpan" class="btn btn-submit">💥 SIMPAN MATAKULIAH</button>
                    </div>
                </form>

                <div class="text-center">
                    <a href="../matakuliah.php" class="back-link">⬅ BACK TO MATAKULIAH</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

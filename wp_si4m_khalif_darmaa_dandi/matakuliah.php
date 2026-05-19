<?php 
session_start();
if(!isset($_SESSION['status'])){
    header('location:index.php');
    exit;
}

include "connect.php";
$sql = "SELECT * FROM `26_matakuliah`";
$result = $getConnect->query($sql);
$data = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Matakuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Montserrat:wght@600;900&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #00f3ff;
            background-image: url('data:image/svg+xml;utf8,<svg width="40" height="40" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="2" fill="%23000" fill-opacity="0.2"/></svg>');
            color: #000;
            min-height: 100vh;
            overflow-x: hidden;
            padding-bottom: 50px;
        }

        /* --- MARQUEE TAPE --- */
        .marquee-container {
            background: #000;
            color: #ffeb3b;
            font-family: 'Bangers', cursive;
            font-size: 1.5rem;
            letter-spacing: 3px;
            padding: 10px 0;
            width: 100vw;
            position: relative;
            left: 50%; right: 50%;
            margin-left: -50vw; margin-right: -50vw;
            white-space: nowrap;
            overflow: hidden;
            border-bottom: 6px solid #ff00ea;
            transform: rotate(-1deg);
            margin-bottom: 40px;
            z-index: 100;
        }
        .marquee-content { display: inline-block; animation: scrollText 15s linear infinite; }
        @keyframes scrollText { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

        /* --- MAIN PANEL --- */
        .premium-container {
            background-color: #fff;
            border: 6px solid #000;
            padding: 40px;
            box-shadow: 15px 15px 0px #000;
            position: relative;
        }
        .premium-container::before {
            content: ''; position: absolute; top: -15px; left: -15px;
            width: 100%; height: 100%;
            border: 6px solid #ff00ea; z-index: -1;
        }

        .header-title {
            font-family: 'Bangers', cursive;
            font-size: 4rem;
            text-transform: uppercase;
            color: #fff;
            -webkit-text-stroke: 2px #000;
            text-shadow: 5px 5px 0px #00f3ff, 10px 10px 0px #000;
            display: inline-block;
            transform: skew(-5deg);
            margin-bottom: 5px;
        }

        .user-badge {
            background: #000; color: #ffeb3b; font-weight: 900;
            padding: 8px 20px; display: inline-block; transform: rotate(-3deg);
            border: 3px solid #ffeb3b; box-shadow: 4px 4px 0px #000;
        }

        /* --- BUTTONS --- */
        .btn-neo {
            font-family: 'Bangers', cursive;
            font-size: 1.2rem; letter-spacing: 2px;
            padding: 10px 20px; border: 4px solid #000;
            border-radius: 0; box-shadow: 5px 5px 0px #000;
            text-transform: uppercase; transition: all 0.1s;
            text-decoration: none; display: inline-block;
        }
        .btn-neo:active { transform: translate(5px, 5px); box-shadow: 0 0 0 #000; }
        .btn-red  { background: #ff2a2a; color: #fff; }
        .btn-red:hover  { background: #000; color: #ff2a2a; }
        .btn-cyan { background: #00f3ff; color: #000; }
        .btn-cyan:hover { background: #fff; color: #000; }
        .btn-yellow { background: #ffeb3b; color: #000; }
        .btn-yellow:hover { background: #000; color: #ffeb3b; }
        .btn-pink { background: #ff00ea; color: #fff; }
        .btn-pink:hover { background: #000; color: #ff00ea; }

        /* --- TABEL --- */
        .table-wrapper { border: 5px solid #000; box-shadow: 10px 10px 0px #000; background: #000; margin-top: 20px; overflow: hidden; }
        .table-premium { width: 100%; margin: 0; background: #fff; }
        .table-premium th, .table-premium td { padding: 15px; border-bottom: 3px solid #000; border-right: 3px solid #000; vertical-align: middle; }
        .table-premium th:last-child, .table-premium td:last-child { border-right: none; }
        .table-premium thead { background: #00f3ff; color: #000; font-family: 'Bangers', cursive; font-size: 1.4rem; letter-spacing: 1px; text-transform: uppercase; }
        .table-premium tbody tr { transition: 0.2s; font-weight: 700; }
        .table-premium tbody tr:nth-child(even) { background-color: #f0feff; }
        .table-premium tbody tr:hover { background-color: #ffeb3b; color: #000; transform: scale(1.01); }

        .angka-badge { background: #000; color: #00f3ff; padding: 5px 12px; border-radius: 20px; font-weight: 900; }
        .kode-tag { background: #ff00ea; color: #fff; border: 2px solid #000; padding: 4px 10px; font-weight: 900; font-size: 0.9rem; }
        .sks-badge { background: #ffeb3b; border: 3px solid #000; padding: 4px 10px; font-weight: 900; box-shadow: 2px 2px 0 #000; }
        .smt-badge { background: #ff2a2a; color: #fff; border: 2px solid #000; padding: 4px 10px; font-weight: 900; }

        .comic-dots {
            position: absolute; bottom: -20px; right: -20px; width: 100px; height: 100px;
            background-image: radial-gradient(#000 30%, transparent 30%); background-size: 15px 15px; z-index: -1;
        }

        .nav-links { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-bottom: 30px; }
    </style>
</head>
<body>

    <div class="marquee-container">
        <div class="marquee-content">
            📚 SELAMAT DATANG DI DAFTAR MATA KULIAH • TABLE: 26_MATAKULIAH • CRUD SYSTEM ACTIVE 📚 SELAMAT DATANG DI DAFTAR MATA KULIAH • TABLE: 26_MATAKULIAH • CRUD SYSTEM ACTIVE 📚
        </div>
    </div>

    <div class="container position-relative">
        <div class="text-center mb-4">
            <h1 class="header-title">Mata Kuliah</h1><br>
            <div class="user-badge mt-2 fs-5">⚡ CAPTAIN: <?= $_SESSION['nama'] ?> ⚡</div>
        </div>

        <div class="nav-links">
            <a href="userpage.php" class="btn-neo btn-pink">👥 DATA USER</a>
            <a href="proses/proseslogout.php" class="btn-neo btn-red">🚪 LOGOUT</a>
        </div>

        <div class="premium-container">
            <div class="comic-dots"></div>
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <h2 class="fw-bold m-0 text-uppercase" style="font-family:'Bangers',cursive;font-size:2.5rem;transform:skew(-5deg);">
                    Daftar Matakuliah
                </h2>
                <a href="form/formTambahMatakuliah.php" class="btn-neo btn-cyan">✨ TAMBAH MATAKULIAH</a>
            </div>

            <div class="table-wrapper table-responsive">
                <table class="table-premium">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>KODE MK</th>
                            <th>NAMA MATAKULIAH</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">SEMESTER</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($data as $d){ ?>
                        <tr>
                            <td class="text-center"><span class="angka-badge"><?= $no ?></span></td>
                            <td><span class="kode-tag"><?= htmlspecialchars($d['kode_matakuliah']) ?></span></td>
                            <td class="fs-6" style="font-weight:900; text-transform:uppercase;"><?= htmlspecialchars($d['nama_matakuliah']) ?></td>
                            <td class="text-center"><span class="sks-badge"><?= $d['sks'] ?> SKS</span></td>
                            <td class="text-center"><span class="smt-badge">SMT <?= $d['semester'] ?></span></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="form/formEditMatakuliah.php?id=<?= $d['id']?>" class="btn-neo btn-yellow px-3 py-1">EDIT</a>
                                    <a href="proses/prosesHapusMatakuliah.php?id=<?= $d['id']?>" 
                                       class="btn-neo btn-red px-3 py-1" 
                                       onclick="return confirm('WARNING! Yakin ingin menghapus matakuliah ini?!')">HAPUS</a>
                                </div>
                            </td>
                        </tr>
                        <?php $no++; } ?>

                        <?php if(empty($data)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4" style="font-family:'Bangers',cursive;font-size:1.5rem;color:#999;">
                                ⚠️ BELUM ADA DATA MATAKULIAH
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

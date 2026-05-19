<?php
session_start();
$pesanError = "";
if(isset($_SESSION['eror'])){
   $pesanError = $_SESSION['eror'];
   session_unset();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SECURE LOGIN | CYBER-COMIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Outfit:wght@400;900&display=swap');

        :root {
            --cyan: #00f3ff;
            --pink: #ff00ea;
            --yellow: #ffeb3b;
            --black: #000000;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #111;
            /* Halftone Background Premium */
            background-image: radial-gradient(rgba(255,255,255,0.1) 2px, transparent 2px);
            background-size: 25px 25px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        /* --- CONTAINER UTAMA --- */
        .login-wrapper {
            width: 100%;
            max-width: 450px;
            position: relative;
        }

        /* Dekorasi Panel Belakang */
        .login-wrapper::before {
            content: 'LOGIN';
            position: absolute;
            top: -50px; left: -20px;
            font-family: 'Bangers';
            font-size: 8rem;
            color: rgba(255,255,255,0.03);
            z-index: -1;
            transform: rotate(-5deg);
        }

        .login-card {
            background: #fff;
            border: 6px solid var(--black);
            padding: 3rem 2rem;
            box-shadow: 15px 15px 0px var(--cyan), 25px 25px 0px var(--pink);
            transform: rotate(-1deg);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .login-card:hover { transform: rotate(0deg) scale(1.02); }

        .glitch-header {
            font-family: 'Bangers', cursive;
            font-size: 4rem;
            color: var(--black);
            line-height: 0.9;
            margin-bottom: 2rem;
            text-align: center;
            text-shadow: 4px 4px 0 var(--cyan);
            animation: glitch 3s infinite;
        }

        @keyframes glitch {
            0% { transform: translate(0); }
            2% { transform: translate(-5px, 2px) skewX(10deg); color: var(--pink); }
            4% { transform: translate(5px, -2px) skewX(-10deg); color: var(--cyan); }
            6% { transform: translate(0); }
        }

        /* --- FORM STYLING --- */
        .form-label { font-weight: 900; text-transform: uppercase; color: var(--black); margin-bottom: 8px; font-size: 0.9rem; }
        
        .form-control {
            border: 4px solid var(--black);
            border-radius: 0;
            padding: 15px;
            font-weight: 700;
            box-shadow: 6px 6px 0px var(--black);
            transition: 0.2s;
        }

        .form-control:focus {
            box-shadow: 10px 10px 0px var(--cyan);
            transform: translate(-4px, -4px);
            outline: none;
            border-color: var(--black);
        }

        .btn-cyber {
            background: var(--yellow);
            color: var(--black);
            font-family: 'Bangers';
            font-size: 2.2rem;
            border: 5px solid var(--black);
            padding: 10px;
            width: 100%;
            box-shadow: 8px 8px 0px var(--black);
            margin-top: 1.5rem;
            transition: 0.1s;
            letter-spacing: 2px;
        }

        .btn-cyber:active { transform: translate(8px, 8px); box-shadow: 0 0 0 transparent; background: var(--cyan); }

        .error-tag {
            background: var(--black);
            color: #ff2e2e;
            padding: 10px;
            font-weight: 900;
            border: 3px solid #ff2e2e;
            transform: skew(-10deg);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Responsive Fixes */
        @media (max-width: 480px) {
            .glitch-header { font-size: 3rem; }
            .login-card { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            <h1 class="glitch-header">AUTHENTICATE</h1>
            
            <?php if($pesanError != ""): ?>
                <div class="error-tag">! ALERT: <?= $pesanError ?> !</div>
            <?php endif; ?>

            <form action="proses/proseslogin.php" method="post">
                <div class="mb-4">
                    <label class="form-label">User Identity</label>
                    <input type="text" name="username" class="form-control" required placeholder="Codename..." autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label">Access Token</label>
                    <input type="password" name="password" class="form-control" required placeholder="Secret Key...">
                </div>
                <button type="submit" name="login" class="btn-cyber">SYSTEM ENTER</button>
            </form>
        </div>
    </div>

</body>
</html>
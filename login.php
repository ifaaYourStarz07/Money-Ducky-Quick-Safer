<?php
session_start();
require 'config.php'; // config.php = class database + $db = new database();

// kalau SUDAH login, langsung ke dashboard
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = mysqli_real_escape_string($db->koneksi, $_POST['username']);
    $p = mysqli_real_escape_string($db->koneksi, $_POST['password']);

    $sql = "SELECT * FROM users 
            WHERE username='$u' AND password=MD5('$p')";
    $q   = mysqli_query($db->koneksi, $sql);

    if (mysqli_num_rows($q) > 0) {
        $user = mysqli_fetch_assoc($q);
        $_SESSION['user_id'] = $user['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Username / password salah 🥺";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>🦆 Duck Wallet - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Baloo 2', system-ui, sans-serif;
        }
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
            background:linear-gradient(180deg,#FDF6EC,#FFF9E6);
        }
        .card{
            background:#FFFFFF;
            padding:40px 35px;
            border-radius:28px;
            box-shadow:0 18px 40px rgba(197,154,106,0.25);
            max-width:380px;
            width:100%;
            text-align:center;
            position:relative;
        }
        .duck{
            font-size:56px;
            margin-bottom:10px;
        }
        h1{
            color:#F4B41A;
            font-size:26px;
            margin-bottom:6px;
        }
        .sub{
            color:#A68B6A;
            margin-bottom:20px;
            font-size:14px;
        }
        .error{
            background:#FFF3B0;
            color:#C2713D;
            padding:8px 12px;
            border-radius:18px;
            margin-bottom:10px;
            font-size:13px;
        }
        input{
            width:100%;
            padding:12px 14px;
            margin:8px 0;
            border-radius:20px;
            border:2px solid #F5E6C8;
            background:#FFF9E6;
            font-size:14px;
            outline:none;
            transition:0.25s;
        }
        input:focus{
            border-color:#F4B41A;
            box-shadow:0 0 0 3px rgba(244,180,26,0.18);
        }
        button{
            width:100%;
            padding:13px;
            margin-top:12px;
            border:none;
            border-radius:22px;
            background:linear-gradient(45deg,#F4B41A,#F6C453);
            color:#614124;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.25s;
        }
        button:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 20px rgba(244,180,26,0.35);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="duck">🦆</div>
        <h1>Duck Wallet</h1>

        <?php if(isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>

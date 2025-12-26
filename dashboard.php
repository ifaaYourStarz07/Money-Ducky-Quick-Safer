<?php
session_start();
require 'config.php'; // config.php = class database + $db = new database();

// kalau BELUM login → balik ke login
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// HAPUS transaksi kalau ada ?hapus=ID di URL
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query(
        $db->koneksi,
        "DELETE FROM transaksi WHERE id=$id AND user_id=$user_id"
    );
    header('Location: dashboard.php');
    exit;
}

// SIMPAN transaksi baru (PRG: POST → redirect → GET)
if (isset($_POST['simpan'])) {
    $jenis    = mysqli_real_escape_string($db->koneksi, $_POST['jenis']);
    $kategori = mysqli_real_escape_string($db->koneksi, $_POST['kategori']);
    $jumlah   = (float)$_POST['jumlah'];
    $ket      = mysqli_real_escape_string($db->koneksi, $_POST['keterangan']);

    if ($jumlah > 0) {
        mysqli_query(
            $db->koneksi,
            "INSERT INTO transaksi (user_id, jenis, kategori, jumlah, tanggal, keterangan)
             VALUES ($user_id, '$jenis', '$kategori', $jumlah, CURDATE(), '$ket')"
        );
    }

    header('Location: dashboard.php');
    exit;
}

// AMBIL data untuk tampilan
$trans = mysqli_query(
    $db->koneksi,
    "SELECT * FROM transaksi 
     WHERE user_id=$user_id 
     ORDER BY tanggal DESC, id DESC"
);

$pemRow = mysqli_fetch_assoc(mysqli_query(
    $db->koneksi,
    "SELECT SUM(jumlah) AS t 
     FROM transaksi 
     WHERE user_id=$user_id AND jenis='pemasukan'"
));
$pem = $pemRow['t'] ?? 0;

$pengRow = mysqli_fetch_assoc(mysqli_query(
    $db->koneksi,
    "SELECT SUM(jumlah) AS t 
     FROM transaksi 
     WHERE user_id=$user_id AND jenis='pengeluaran'"
));
$peng  = $pengRow['t'] ?? 0;

$saldo = $pem - $peng;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>🦆 Duck Wallet - Dashboard</title>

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
            background:linear-gradient(180deg,#FDF6EC,#FFF9E6);
            padding:20px;
        }
        .top{
            background:#FFFFFF;
            border-radius:26px;
            padding:22px 24px;
            box-shadow:0 15px 35px rgba(197,154,106,0.25);
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:20px;
        }
        .top-left{
            display:flex;
            align-items:center;
            gap:14px;
        }
        .circle{
            width:56px;
            height:56px;
            border-radius:50%;
            background:#FFF3B0;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
        }
        .title-main{
            font-size:22px;
            color:#614124;
        }
        .subtitle{
            font-size:13px;
            color:#A68B6A;
        }
        .saldo-box{
            text-align:right;
        }
        .saldo-label{
            font-size:13px;
            color:#A68B6A;
        }
        .saldo-value{
            font-size:24px;
            color:#F4B41A;
        }
        .layout{
            display:grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1.4fr);
            gap:18px;
        }
        @media(max-width:900px){
            .layout{ grid-template-columns:1fr; }
        }
        .card{
            background:#FFFFFF;
            border-radius:24px;
            padding:18px 20px;
            box-shadow:0 10px 26px rgba(0,0,0,0.05);
        }
        .card-title{
            font-size:16px;
            color:#614124;
            margin-bottom:10px;
            display:flex;
            align-items:center;
            gap:6px;
        }
        .badge{
            border-radius:999px;
            font-size:12px;
            padding:3px 9px;
            background:#FFF3B0;
            color:#946234;
        }
        input, select, textarea{
            width:100%;
            padding:10px 11px;
            margin:6px 0;
            border-radius:18px;
            border:2px solid #F5E6C8;
            background:#FFF9E6;
            font-size:13px;
            outline:none;
            resize:vertical;
            min-height:40px;
            transition:0.2s;
        }
        input:focus, select:focus, textarea:focus{
            border-color:#F4B41A;
            box-shadow:0 0 0 3px rgba(244,180,26,0.18);
        }
        button{
            width:100%;
            padding:11px;
            border:none;
            border-radius:20px;
            background:linear-gradient(45deg,#F4B41A,#F6C453);
            color:#614124;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            margin-top:6px;
            transition:0.2s;
        }
        button:hover{
            transform:translateY(-1px);
            box-shadow:0 8px 18px rgba(244,180,26,0.35);
        }
        .stats{
            display:flex;
            gap:12px;
            margin-top:8px;
        }
        .stat{
            flex:1;
            border-radius:18px;
            padding:10px 12px;
            background:#FFF9E6;
        }
        .stat-label{
            font-size:12px;
            color:#A68B6A;
        }
        .stat-value{
            font-size:15px;
            font-weight:600;
        }
        .stat-income{ color:#4C9A2A; }
        .stat-expense{ color:#D46A6A; }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:6px;
            font-size:13px;
        }
        th, td{
            padding:9px 8px;
            border-bottom:1px solid #F2E3CE;
            text-align:left;
        }
        th{
            background:#FFF3B0;
            color:#614124;
            position:sticky;
            top:0;
            z-index:1;
        }
        .row-income{ background:#F4FFE9; }
        .row-expense{ background:#FFF1F1; }
        .amount-income{ color:#4C9A2A; font-weight:600; }
        .amount-expense{ color:#D46A6A; font-weight:600; }
        .del{
            padding:5px 10px;
            border-radius:14px;
            background:#FFE0B2;
            color:#8B4A1F;
            text-decoration:none;
            font-size:12px;
        }
        .del:hover{
            background:#FFC68A;
        }
        .logout{
            margin-top:15px;
            text-align:right;
        }
        .logout a{
            font-size:13px;
            color:#A6682D;
            text-decoration:none;
            padding:6px 12px;
            border-radius:16px;
            background:#FFF3B0;
        }
    </style>
</head>
<body>
    <div class="top">
        <div class="top-left">
            <div class="circle">🦆</div>
            <div>
                <div class="title-main">Duck Wallet</div>
                <div class="subtitle">Save your money quick-quick</div>
            </div>
        </div>
        <div class="saldo-box">
            <div class="saldo-label">Saldo sekarang</div>
            <div class="saldo-value">Rp <?= number_format($saldo,0,',','.') ?></div>
        </div>
    </div>

    <div class="layout">
        <div class="card">
            <div class="card-title">
                ➕ Transaksi Baru <span class="badge">hari ini</span>
            </div>
            <form method="post">
                <select name="jenis" required>
                    <option value="pemasukan">💰 Pemasukan</option>
                    <option value="pengeluaran">💸 Pengeluaran</option>
                </select>
                <input type="text" name="kategori" placeholder="Contoh: Gaji, Jajan, Transport" required>
                <input type="number" name="jumlah" step="0.01" placeholder="Jumlah (Rp)" required>
                <textarea name="keterangan" placeholder="Catatan kecil (opsional)"></textarea>
                <button type="submit" name="simpan">Simpan Transaksi 🦆</button>
            </form>

            <div class="stats">
                <div class="stat">
                    <div class="stat-label">Total pemasukan</div>
                    <div class="stat-value stat-income">Rp <?= number_format($pem,0,',','.') ?></div>
                </div>
                <div class="stat">
                    <div class="stat-label">Total pengeluaran</div>
                    <div class="stat-value stat-expense">Rp <?= number_format($peng,0,',','.') ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">📋 Riwayat Transaksi</div>
            <div style="max-height:350px; overflow:auto; border-radius:16px;">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                    <?php while($r = mysqli_fetch_assoc($trans)): 
                        $rowClass = $r['jenis']=='pemasukan' ? 'row-income' : 'row-expense';
                        $amtClass = $r['jenis']=='pemasukan' ? 'amount-income' : 'amount-expense';
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><?= $r['id'] ?></td>
                        <td><?= $r['jenis']=='pemasukan' ? 'Pemasukan' : 'Pengeluaran' ?></td>
                        <td><?= htmlspecialchars($r['kategori']) ?></td>
                        <td class="<?= $amtClass ?>">Rp <?= number_format($r['jumlah'],0,',','.') ?></td>
                        <td><?= $r['tanggal'] ?></td>
                        <td>
                            <a class="del" href="?hapus=<?= $r['id'] ?>" onclick="return confirm('Yakin hapus transaksi ini? 🥺')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
            <div class="logout">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>

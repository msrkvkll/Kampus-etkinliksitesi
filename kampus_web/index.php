<?php
session_start();
include 'db.php';

if (!isset($_SESSION['giris'])) {
    header("Location: giris.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM etkinlikler WHERE user_id=? ORDER BY tarih ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$etkinlikler = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Etkinliklerim</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4F6FA;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #0A3D62;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
            margin: 0;
        }

        .btn {
            background-color: #FFC312;
            color: black;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #e0ac00;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            color: #0A3D62;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }

        .card .tarih {
            margin-top: 10px;
            font-weight: bold;
            color: #222;
        }

        .card .actions {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }

        .card .actions a {
            background-color: #0A3D62;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            text-decoration: none;
            transition: 0.2s;
        }

        .card .actions a:hover {
            background-color: #062b45;
        }
    </style>
</head>
<body>

<header>
    <h1>Etkinliklerim</h1>
    <div>
        <a href="etkinlik_ekle.php" class="btn">+ Yeni Etkinlik</a>
        <a href="cikis.php" class="btn" style="margin-left: 10px;">Çıkış Yap</a>
    </div>
</header>

<div class="container">
    <?php while ($etkinlik = $etkinlikler->fetch_assoc()): ?>
        <div class="card">
            <div>
                <h3><?= htmlspecialchars($etkinlik['baslik']) ?></h3>
                <p><?= htmlspecialchars($etkinlik['aciklama']) ?></p>
                <div class="tarih">📅 <?= date('d.m.Y', strtotime($etkinlik['tarih'])) ?></div>
            </div>
            <div class="actions">
                <a href="duzenle.php?id=<?= $etkinlik['id'] ?>">Düzenle</a>
                <a href="sil.php?id=<?= $etkinlik['id'] ?>" onclick="return confirm('Bu etkinliği silmek istediğinize emin misiniz?')">Sil</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['giris'])) {
    header("Location: giris.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT kullanici_adi FROM kullanicilar WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$sonuc = $stmt->get_result()->fetch_assoc();
$kullanici_adi = $sonuc['kullanici_adi'];

$etkinlik_sayisi = $conn->query("SELECT COUNT(*) as sayi FROM etkinlikler WHERE user_id=$user_id")->fetch_assoc()['sayi'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Profilim</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #F4F6FA;
            padding: 40px;
        }

        .box {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        h2 {
            color: #0A3D62;
            text-align: center;
        }

        .info {
            margin-top: 20px;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            background: #0A3D62;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Merhaba, <?= htmlspecialchars($kullanici_adi) ?> 👋</h2>
    <p class="info"><strong>Toplam etkinliğiniz:</strong> <?= $etkinlik_sayisi ?></p>

    <a href="sifre_degistir.php" class="btn">Şifre Değiştir</a>
    <a href="index.php" class="btn">Ana Sayfa</a>
</div>

</body>
</html>

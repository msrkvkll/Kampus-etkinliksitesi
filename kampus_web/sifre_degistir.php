<?php
session_start();
include 'db.php';

if (!isset($_SESSION['giris'])) {
    header("Location: giris.php");
    exit();
}

$hata = $basarili = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $yeni = trim($_POST['sifre']);
    if (strlen($yeni) < 4) {
        $hata = "Şifre en az 4 karakter olmalı.";
    } else {
        $hash = password_hash($yeni, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE kullanicilar SET sifre=? WHERE id=?");
        $stmt->bind_param("si", $hash, $user_id);
        $stmt->execute();
        $basarili = "Şifreniz başarıyla değiştirildi!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şifre Değiştir</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            padding: 12px;
            background: #0A3D62;
            color: white;
            border: none;
            width: 100%;
            border-radius: 8px;
        }

        .mesaj {
            text-align: center;
            margin-top: 15px;
        }

        .geri {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0A3D62;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="form">
    <h2>Şifre Değiştir</h2>

    <?php if ($hata): ?><p class="mesaj" style="color:red;"><?= $hata ?></p><?php endif; ?>
    <?php if ($basarili): ?><p class="mesaj" style="color:green;"><?= $basarili ?></p><?php endif; ?>

    <form method="POST">
        <input type="password" name="sifre" placeholder="Yeni Şifre" required>
        <button type="submit">Güncelle</button>
    </form>

    <a class="geri" href="profil.php">⬅ Geri Dön</a>
</div>

</body>
</html>

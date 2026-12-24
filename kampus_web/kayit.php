<?php
session_start();
include 'db.php';

$hata = "";
$basarili = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    if (empty($kullanici_adi) || empty($sifre)) {
        $hata = "Kullanıcı adı ve şifre boş olamaz.";
    } else {
        // Kullanıcı zaten var mı kontrol et
        $stmt = $conn->prepare("SELECT id FROM kullanicilar WHERE kullanici_adi=?");
        $stmt->bind_param("s", $kullanici_adi);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $hata = "Bu kullanıcı adı zaten alınmış.";
        } else {
            // Yeni kullanıcı ekle
           $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO kullanicilar (kullanici_adi, sifre) VALUES (?, ?)");
$stmt->bind_param("ss", $kullanici_adi, $sifre_hash);
            if ($stmt->execute()) {
                $basarili = "Kayıt başarılı! Giriş yapabilirsiniz.";
            } else {
                $hata = "Kayıt sırasında bir hata oluştu.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4F6FA;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #0A3D62;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            background-color: #FFC312;
            color: black;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #e0ac00;
        }

        .mesaj {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .hata { color: red; }
        .basarili { color: green; }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0A3D62;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Kayıt Ol</h2>

    <?php if ($hata): ?>
        <div class="mesaj hata"><?= htmlspecialchars($hata) ?></div>
    <?php elseif ($basarili): ?>
        <div class="mesaj basarili"><?= htmlspecialchars($basarili) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit">Kayıt Ol</button>
    </form>

    <a href="giris.php">Zaten bir hesabın var mı? Giriş Yap</a>
</div>

</body>
</html>

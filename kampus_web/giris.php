<?php
session_start();
include 'db.php';

$hata = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    if (empty($kullanici_adi) || empty($sifre)) {
        $hata = "Lütfen kullanıcı adı ve şifre girin.";
    } else {
        $stmt = $conn->prepare("SELECT id, sifre FROM kullanicilar WHERE kullanici_adi = ?");
        $stmt->bind_param("s", $kullanici_adi);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // Şifreyi doğrula
            if (password_verify($sifre, $row['sifre'])) {
                $_SESSION['giris'] = true;
                $_SESSION['user_id'] = $row['id'];
                header("Location: index.php");
                exit();
            } else {
                $hata = "Hatalı şifre!";
            }
        } else {
            $hata = "Kullanıcı bulunamadı.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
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
            background-color: #0A3D62;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .mesaj {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: red;
        }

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
    <h2>Giriş Yap</h2>

    <?php if ($hata): ?>
        <div class="mesaj"><?= htmlspecialchars($hata) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit">Giriş Yap</button>
    </form>

    <a href="kayit.php">Hesabın yok mu? Kayıt Ol</a>
</div>

</body>
</html>

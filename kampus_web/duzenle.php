<?php
session_start();
include 'db.php';

if (!isset($_SESSION['giris'])) {
    header("Location: giris.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Etkinlik ID'si belirtilmedi.";
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Etkinliği çek
$stmt = $conn->prepare("SELECT * FROM etkinlikler WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Bu etkinliği düzenleme yetkiniz yok.";
    exit();
}

$etkinlik = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $baslik = $_POST['baslik'];
    $aciklama = $_POST['aciklama'];
    $tarih = $_POST['tarih'];

    $stmt = $conn->prepare("UPDATE etkinlikler SET baslik=?, aciklama=?, tarih=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssii", $baslik, $aciklama, $tarih, $id, $user_id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $hata = "Etkinlik güncellenemedi.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Etkinlik Düzenle</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4F6FA;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #0A3D62;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        textarea,
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        button {
            background-color: #FFC312;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #e0ac00;
        }

        .hata {
            color: red;
            text-align: center;
            margin-bottom: 15px;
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

<div class="container">
    <h2>Etkinliği Düzenle</h2>

    <?php if (!empty($hata)): ?>
        <div class="hata"><?= htmlspecialchars($hata) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="baslik">Etkinlik Başlığı</label>
        <input type="text" name="baslik" id="baslik" value="<?= htmlspecialchars($etkinlik['baslik']) ?>" required>

        <label for="aciklama">Açıklama</label>
        <textarea name="aciklama" id="aciklama" rows="4" required><?= htmlspecialchars($etkinlik['aciklama']) ?></textarea>

        <label for="tarih">Tarih</label>
        <input type="date" name="tarih" id="tarih" value="<?= $etkinlik['tarih'] ?>" required>

        <button type="submit">Güncelle</button>
    </form>

    <a href="index.php">← Geri Dön</a>
</div>

</body>
</html>

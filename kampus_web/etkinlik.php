<?php
include 'db.php';

if (!isset($_GET['id'])) die("Etkinlik ID eksik");

$id = intval($_GET['id']);

// Etkinlik bilgisi
$etkinlik = $conn->query("SELECT * FROM etkinlikler WHERE id=$id")->fetch_assoc();

// Yorumlar
$yorumlar = $conn->query("SELECT * FROM yorumlar WHERE etkinlik_id=$id ORDER BY tarih DESC");

// Yeni yorum ekle
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['yorum'])) {
    $yorum = $conn->real_escape_string($_POST['yorum']);
    $conn->query("INSERT INTO yorumlar (etkinlik_id, yorum) VALUES ($id, '$yorum')");
    header("Location: etkinlik.php?id=$id");
    exit();
}
?>

<h2><?= htmlspecialchars($etkinlik['baslik']) ?></h2>
<small><?= $etkinlik['tarih'] ?></small>
<p><?= nl2br(htmlspecialchars($etkinlik['aciklama'])) ?></p>

<h3>Yorumlar (<?= $yorumlar->num_rows ?>)</h3>
<ul>
<?php while($y = $yorumlar->fetch_assoc()): ?>
    <li><?= htmlspecialchars($y['yorum']) ?> (<?= $y['tarih'] ?>)</li>
<?php endwhile; ?>
</ul>

<form method="post">
    <textarea name="yorum" required placeholder="Yorum yaz..."></textarea><br>
    <button type="submit">Yorum Yap</button>
</form>

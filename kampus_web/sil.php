<?php
session_start();
if (!isset($_SESSION['giris'])) {
    header("Location: giris.php");
    exit();
}
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    $check = $conn->prepare("SELECT * FROM etkinlikler WHERE id = ? AND user_id = ?");
    $check->bind_param("ii", $id, $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $delete = $conn->prepare("DELETE FROM etkinlikler WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();
    }
}
header("Location: index.php");
exit();
?>
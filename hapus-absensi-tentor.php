
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$tentor_id = (int) $_SESSION['user_id'];

$stmt = $koneksi->prepare(
    "DELETE FROM absensi_tentor WHERE id = ? AND tentor_id = ?"
);
$stmt->bind_param("ii", $id, $tentor_id);
$stmt->execute();

header("Location: absensi-tentor.php");
exit;
?>

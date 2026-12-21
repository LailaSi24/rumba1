<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: proses-login.php");
    exit;
}

$tentor_id = (int) $_SESSION['user_id'];
$tanggal = $_POST['tanggal'] ?? '';
$status = $_POST['status'] ?? '';
$keterangan = trim($_POST['keterangan'] ?? '');

if (!in_array($status, ['Hadir', 'Izin', 'Sakit', 'Alpa'], true) || !$tanggal) {
    die("Data absensi tidak valid.");
}

$stmt = $koneksi->prepare(
    "SELECT id FROM absensi_tentor
     WHERE tentor_id = ? AND tanggal = ?"
);
$stmt->bind_param("is", $tentor_id, $tanggal);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo "<script>
        alert('Kamu sudah mengisi absensi pada tanggal tersebut.');
        window.location='absensi-tentor.php';
    </script>";
    exit;
}

$stmt = $koneksi->prepare(
    "INSERT INTO absensi_tentor
     (tentor_id, tanggal, status, keterangan)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("isss", $tentor_id, $tanggal, $status, $keterangan);
$stmt->execute();

header("Location: absensi-tentor.php");
exit;
?>

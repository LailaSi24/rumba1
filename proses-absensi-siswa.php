<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$tentor_id = (int) $_SESSION['user_id'];
$anak_id = (int) ($_POST['anak_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$status = $_POST['status'] ?? '';
$keterangan = trim($_POST['keterangan'] ?? '');

if (!$anak_id || !$tanggal ||
    !in_array($status, ['Hadir', 'Izin', 'Sakit', 'Alpa'], true)) {
    die("Data absensi siswa tidak valid.");
}

// Pastikan siswa memang ditugaskan kepada tentor ini
$stmt = $koneksi->prepare(
    "SELECT id FROM anak WHERE id = ? AND tentor_id = ?"
);
$stmt->bind_param("ii", $anak_id, $tentor_id);
$stmt->execute();

if (!$stmt->get_result()->fetch_assoc()) {
    die("Siswa tidak ditemukan atau bukan tanggung jawabmu.");
}

$stmt = $koneksi->prepare(
    "INSERT INTO absensi_siswa
     (anak_id, tentor_id, tanggal, status, keterangan)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    "iisss",
    $anak_id,
    $tentor_id,
    $tanggal,
    $status,
    $keterangan
);
$stmt->execute();

header("Location: absensi-tentor.php");
exit;
?>

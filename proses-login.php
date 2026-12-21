<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = $koneksi->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

$row = $sql->fetch_assoc();
$result = $sql->num_rows;

if ($result == TRUE) {

    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['nama'] = $row['nama'];
    $_SESSION['role'] = $row['role'];

    if ($row['role'] == 'owner') {
        header("location:proses-absensi-tentor.php");
    } else {
        header("location:proses-absensi-tentor.php");
    }

    exit;

} else {
    echo "<script>
        alert('Username atau password salah!');
        document.location.href='login.php';
    </script>";
}
?>
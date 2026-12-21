<?php
if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') {
    $pesan = "Username atau password salah!";
} else {
    $pesan = "";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login RUMBA</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>

<body>
<div class="login-container">

    <div class="login-box">

        <div class="login-logo">
            <span>RUMBA</span>
            <p>Rumah Belajar Anak</p>
        </div>

        <div class="login-icon">
            📚
        </div>

        <h2>Selamat Datang!</h2>

        <p class="description">
            Silakan masuk untuk melanjutkan aktivitas belajar.
        </p>

        <?php if ($pesan != "") { ?>
            <div class="login-error">
                <?php echo $pesan; ?>
            </div>
        <?php } ?>

        <form action="proses-login.php" method="POST">

            <div class="login-input">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required>
            </div>

            <div class="login-input">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" name="login">
                Masuk ke Akun
            </button>

        </form>

        <p class="login-footer">
            RUMBA - Rumah Belajar Anak
        </p>

        <a href="index.php" class="btn package-btn">Kembali</a>
    </div>

</div>

</body>
</html>

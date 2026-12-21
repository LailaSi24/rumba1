<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Tentor - RUMBA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">RUMBA<span>.</span></div>
    <nav>
        <a href="index-tentor.php">Dasbor</a>
        <a href="absensi-tentor.php" class="active">Absensi</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="absen-wrapper">

    <div class="absen-heading">
        <small>HALO, <?= htmlspecialchars($tentor['nama']) ?>!</small>
        <h1>Absensi Tentor</h1>
        <p>Isi kehadiranmu dan catat kehadiran siswa RUMBA.</p>
    </div>

    <!-- FORM ABSENSI DIRI -->
    <section class="absen-card">
        <h2>Absensi Diri Sendiri</h2>

        <form action="proses-absensi-tentor.php" method="POST"
              class="absen-form">

            <div class="absen-field">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="absen-field">
                <label>Status Kehadiran</label>
                <select name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>

            <div class="absen-field">
                <label>Keterangan</label>
                <textarea name="keterangan"
                          placeholder="Keterangan jika ada..."></textarea>
            </div>

            <button type="submit" class="absen-btn">
                Simpan Absensi
            </button>
        </form>

        <h3 class="absen-subtitle">Riwayat Absensi Saya</h3>

        <div class="absen-table-wrap">
            <table class="absen-table">
                <tr>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($data = $riwayatDiri->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($data['tanggal']) ?></td>
                    <td><?= htmlspecialchars($data['status']) ?></td>
                    <td><?= htmlspecialchars($data['keterangan']) ?></td>
                    <td>
                        <a href="edit-absensi-tentor.php?id=<?= $data['id'] ?>">
                            Edit
                        </a>

                        <form action="hapus-absensi-tentor.php"
                              method="POST"
                              onsubmit="return confirm('Hapus absensi ini?')">
                            <input type="hidden" name="id"
                                   value="<?= $data['id'] ?>">
                            <button type="submit" class="hapus-btn">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </section>

    <!-- FORM ABSENSI SISWA -->
    <section class="absen-card">
        <h2>Absensi Siswa</h2>

        <form action="proses-absensi-siswa.php" method="POST"
              class="absen-form">

            <div class="absen-field">
                <label>Nama Siswa</label>
                <select name="anak_id" required>
                    <option value="">Pilih Siswa</option>

                    <?php while ($anak = $daftarAnak->fetch_assoc()): ?>
                    <option value="<?= $anak['id'] ?>">
                        <?= htmlspecialchars($anak['nama']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="absen-field">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="absen-field">
                <label>Status Kehadiran</label>
                <select name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>

            <div class="absen-field">
                <label>Keterangan</label>
                <textarea name="keterangan"
                          placeholder="Keterangan siswa..."></textarea>
            </div>

            <button type="submit" class="absen-btn">
                Simpan Absensi Siswa
            </button>
        </form>

        <h3 class="absen-subtitle">Riwayat Absensi Siswa</h3>

        <div class="absen-table-wrap">
            <table class="absen-table">
                <tr>
                    <th>Nama Siswa</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($data = $riwayatSiswa->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($data['nama']) ?></td>
                    <td><?= htmlspecialchars($data['tanggal']) ?></td>
                    <td><?= htmlspecialchars($data['status']) ?></td>
                    <td><?= htmlspecialchars($data['keterangan']) ?></td>
                    <td>
                        <a href="edit-absensi-siswa.php?id=<?= $data['id'] ?>">
                            Edit
                        </a>

                        <form action="hapus-absensi-siswa.php"
                              method="POST"
                              onsubmit="return confirm('Hapus absensi siswa ini?')">
                            <input type="hidden" name="id"
                                   value="<?= $data['id'] ?>">
                            <button type="submit" class="hapus-btn">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </section>

</main>
</body>
</html>

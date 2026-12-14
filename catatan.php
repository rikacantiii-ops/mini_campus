
<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $matkul = trim($_POST['mata_kuliah']);
    $isi = trim($_POST['isi_catatan']);

    if ($judul !== '' && $matkul !== '' && $isi !== '') {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO catatan (judul, mata_kuliah, isi_catatan)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sss", $judul, $matkul, $isi);
        mysqli_stmt_execute($stmt);

        header("Location: catatan.php");
        exit;
    }
}

$result = mysqli_query($conn,
    "SELECT * FROM catatan ORDER BY tanggal_dibuat DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Kuliah | MINI CAMPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MINI CAMPUS</h1>
    <p>Tempat menyimpan catatan perkuliahanmu.</p>

    <div class="card">
        <h2>Tambah Catatan</h2>

        <form method="POST">
            <input type="text" name="judul"
                placeholder="Judul catatan" required>

            <input type="text" name="mata_kuliah"
                placeholder="Nama mata kuliah" required>

            <textarea name="isi_catatan"
                placeholder="Tulis catatan kuliah di sini..."
                rows="6" required></textarea>

            <button type="submit">Simpan Catatan</button>
        </form>
    </div>

    <div class="card">
        <h2>Catatan Tersimpan</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($catatan = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($catatan['judul']); ?></h3>
                    <p><?= htmlspecialchars($catatan['mata_kuliah']); ?></p>
                    <p><?= nl2br(htmlspecialchars($catatan['isi_catatan'])); ?></p>
                    <small><?= htmlspecialchars($catatan['tanggal_dibuat']); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Belum ada catatan kuliah.</p>
        <?php endif; ?>
    </div>

    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>
</div>

</body>
</html>

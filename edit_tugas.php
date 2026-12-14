
<?php
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    die("ID tugas tidak ditemukan.");
}

$id = (int) $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama_tugas']);
    $matkul = trim($_POST['mata_kuliah']);
    $deskripsi = trim($_POST['deskripsi']);
    $deadline = $_POST['deadline'];
    $prioritas = $_POST['prioritas'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($conn,
        "UPDATE tugas SET
        nama_tugas = ?,
        mata_kuliah = ?,
        deskripsi = ?,
        deadline = ?,
        prioritas = ?,
        status = ?
        WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt, "ssssssi",
        $nama, $matkul, $deskripsi,
        $deadline, $prioritas, $status, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: daftar_tugas.php");
        exit;
    } else {
        echo "Gagal memperbarui tugas.";
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM tugas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tugas = mysqli_fetch_assoc($result);

if (!$tugas) {
    die("Tugas tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas | MINI CAMPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MINI CAMPUS</h1>
    <p>Perbarui informasi tugas kuliahmu.</p>

    <div class="card">
        <h2>Edit Tugas</h2>

        <form method="POST">
            <input type="text" name="nama_tugas"
                value="<?= htmlspecialchars($tugas['nama_tugas']); ?>" required>

            <input type="text" name="mata_kuliah"
                value="<?= htmlspecialchars($tugas['mata_kuliah']); ?>" required>

            <textarea name="deskripsi"><?= htmlspecialchars($tugas['deskripsi']); ?></textarea>

            <label>Deadline</label>
            <input type="date" name="deadline"
                value="<?= htmlspecialchars($tugas['deadline']); ?>" required>

            <label>Prioritas</label>
            <select name="prioritas">
                <?php foreach (['Rendah', 'Sedang', 'Tinggi'] as $p): ?>
                    <option value="<?= $p; ?>"
                        <?= $tugas['prioritas'] === $p ? 'selected' : ''; ?>>
                        <?= $p; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Status</label>
            <select name="status">
                <?php foreach (['Belum Dikerjakan', 'Sedang Dikerjakan', 'Selesai'] as $s): ?>
                    <option value="<?= $s; ?>"
                        <?= $tugas['status'] === $s ? 'selected' : ''; ?>>
                        <?= $s; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <p><a href="daftar_tugas.php">Kembali</a></p>
    </div>
</div>

</body>
</html>

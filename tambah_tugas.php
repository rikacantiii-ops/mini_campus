
<?php
require_once 'config/database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_tugas"]);
    $matkul = trim($_POST["mata_kuliah"]);
    $deskripsi = trim($_POST["deskripsi"]);
    $deadline = $_POST["deadline"];
    $prioritas = $_POST["prioritas"];

    if ($nama !== "" && $matkul !== "" && $deadline !== "") {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO tugas (nama_tugas, mata_kuliah, deskripsi, deadline, prioritas)
             VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "sssss",
            $nama, $matkul, $deskripsi, $deadline, $prioritas
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: daftar_tugas.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan tugas.";
        }
    } else {
        $pesan = "Mohon lengkapi data wajib.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas | MINI CAMPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MINI CAMPUS</h1>
    <p>Tambahkan tugas perkuliahan baru.</p>

    <div class="card">
        <h2>Form Tambah Tugas</h2>

        <?php if ($pesan !== ""): ?>
            <p><?= htmlspecialchars($pesan); ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="nama_tugas"
                placeholder="Nama tugas" required>

            <input type="text" name="mata_kuliah"
                placeholder="Nama mata kuliah" required>

            <textarea name="deskripsi"
                placeholder="Deskripsi tugas"></textarea>

            <label>Deadline</label>
            <input type="date" name="deadline" required>

            <label>Prioritas</label>
            <select name="prioritas">
                <option value="Rendah">Rendah</option>
                <option value="Sedang" selected>Sedang</option>
                <option value="Tinggi">Tinggi</option>
            </select>

            <button type="submit">Simpan Tugas</button>
        </form>

        <p><a href="daftar_tugas.php">Kembali ke Daftar Tugas</a></p>
    </div>
</div>

</body>
</html>

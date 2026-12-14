
<?php
require_once 'config/database.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matkul = trim($_POST['mata_kuliah']);
    $dosen = trim($_POST['nama_dosen']);
    $hari = $_POST['hari'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $ruangan = trim($_POST['ruangan']);

    if ($matkul !== '' && $hari !== '' && $mulai < $selesai) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO jadwal
            (mata_kuliah, nama_dosen, hari, jam_mulai, jam_selesai, ruangan)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "ssssss",
            $matkul, $dosen, $hari, $mulai, $selesai, $ruangan
        );

        mysqli_stmt_execute($stmt);
        header("Location: jadwal.php");
        exit;
    } else {
        $pesan = "Periksa kembali data dan jam perkuliahan.";
    }
}

$urutanHari = "FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')";
$result = mysqli_query($conn, "SELECT * FROM jadwal ORDER BY $urutanHari, jam_mulai");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jadwal Kuliah | MINI CAMPUS</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MINI CAMPUS</h1>
    <p>Atur jadwal perkuliahanmu.</p>

    <div class="card">
        <h2>Tambah Jadwal</h2>

        <?php if ($pesan): ?>
            <p><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="mata_kuliah"
                placeholder="Nama mata kuliah" required>

            <input type="text" name="nama_dosen"
                placeholder="Nama dosen">

            <label>Hari</label>
            <select name="hari" required>
                <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari): ?>
                    <option value="<?= $hari ?>"><?= $hari ?></option>
                <?php endforeach; ?>
            </select>

            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" required>

            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" required>

            <input type="text" name="ruangan"
                placeholder="Ruangan">

            <button type="submit">Simpan Jadwal</button>
        </form>
    </div>

    <div class="card">
        <h2>Jadwal Perkuliahan</h2>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>Hari</th>
                <th>Mata Kuliah</th>
                <th>Dosen</th>
                <th>Waktu</th>
                <th>Ruangan</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($j = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($j['hari']) ?></td>
                        <td><?= htmlspecialchars($j['mata_kuliah']) ?></td>
                        <td><?= htmlspecialchars($j['nama_dosen'] ?? '') ?></td>
                        <td><?= substr($j['jam_mulai'],0,5) ?> - <?= substr($j['jam_selesai'],0,5) ?></td>
                        <td><?= htmlspecialchars($j['ruangan'] ?? '') ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">Belum ada jadwal kuliah.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>
</div>

</body>
</html>


<?php
require_once 'config/database.php';

$query = mysqli_query($conn, "SELECT * FROM tugas ORDER BY deadline ASC");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas | MINI CAMPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>MINI CAMPUS</h1>
    <p>Kelola seluruh tugas perkuliahanmu dengan mudah.</p>

    <div class="card">
        <h2>Daftar Tugas Kuliah</h2>

        <table border="1" cellpadding="12" cellspacing="0" width="100%">
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Mata Kuliah</th>
                <th>Deadline</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($query) > 0):
                while ($tugas = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($tugas['nama_tugas']); ?></td>
                <td><?= htmlspecialchars($tugas['mata_kuliah']); ?></td>
                <td><?= htmlspecialchars($tugas['deadline']); ?></td>
                <td><?= htmlspecialchars($tugas['prioritas']); ?></td>
                <td><?= htmlspecialchars($tugas['status']); ?></td>
               <td>
    <a href="edit_tugas.php?id=<?= $tugas['id']; ?>">Edit</a>

    <a href="hapus_tugas.php?id=<?= $tugas['id']; ?>"
       onclick="return confirm('Yakin ingin menghapus tugas ini?')">
       Hapus
    </a>
</td>
            </tr>
            <?php
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="7">Belum ada tugas yang ditambahkan.</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>

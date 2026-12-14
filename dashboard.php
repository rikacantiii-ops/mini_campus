
<?php
require_once 'config/database.php';

// Menghitung total tugas
$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jumlah FROM tugas"))['jumlah'];

// Menghitung tugas belum dikerjakan
$belum = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jumlah FROM tugas WHERE status='Belum Dikerjakan'"))['jumlah'];

// Menghitung tugas sedang dikerjakan
$proses = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jumlah FROM tugas WHERE status='Sedang Dikerjakan'"))['jumlah'];

// Menghitung tugas selesai
$selesai = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jumlah FROM tugas WHERE status='Selesai'"))['jumlah'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | MINI CAMPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <?php include 'navbar.php'; ?>

    
    <h1>MINI CAMPUS</h1>
    <p>Ringkasan Aktivitas Perkuliahan</p>

    <div class="card">
        <h2>Selamat Datang di MINI CAMPUS!</h2>
        <p>Kelola aktivitas perkuliahanmu dalam satu tempat.</p>
    </div>

    <div class="card">
        <h2>Ringkasan Tugas</h2>

        <div class="dashboard-stats">
            <div class="stat-box">
                <h3><?= $total; ?></h3>
                <p>Total Tugas</p>
            </div>

            <div class="stat-box">
                <h3><?= $belum; ?></h3>
                <p>Belum Dikerjakan</p>
            </div>

            <div class="stat-box">
                <h3><?= $proses; ?></h3>
                <p>Sedang Dikerjakan</p>
            </div>

            <div class="stat-box">
                <h3><?= $selesai; ?></h3>
                <p>Selesai</p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Menu Utama</h2>

        <p><a href="daftar_tugas.php">📚 Daftar Tugas</a></p>
        <p><a href="tambah_tugas.php">➕ Tambah Tugas</a></p>
        <p><a href="kalender.php">📅 Kalender Deadline</a></p>
        <p><a href="catatan.php">📝 Catatan Kuliah</a></p>
        <p><a href="jadwal.php">📚 Jadwal Perkuliahan</a></p>
    </div>

</div>

</body>
</html>

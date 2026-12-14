
<?php
require_once 'config/database.php';

$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date('m');
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

if ($bulan < 1 || $bulan > 12) {
    $bulan = (int) date('m');
}

$jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
$hariPertama = (int) date('N', strtotime("$tahun-$bulan-01"));

$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
    4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September',
    10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$query = mysqli_prepare($conn,
    "SELECT * FROM tugas WHERE MONTH(deadline)=? AND YEAR(deadline)=?"
);
mysqli_stmt_bind_param($query, "ii", $bulan, $tahun);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

$tugasPerTanggal = [];

while ($row = mysqli_fetch_assoc($result)) {
    $tanggal = (int) date('j', strtotime($row['deadline']));
    $tugasPerTanggal[$tanggal][] = $row;
}

$bulanSebelumnya = $bulan - 1;
$tahunSebelumnya = $tahun;
if ($bulanSebelumnya < 1) {
    $bulanSebelumnya = 12;
    $tahunSebelumnya--;
}

$bulanBerikutnya = $bulan + 1;
$tahunBerikutnya = $tahun;
if ($bulanBerikutnya > 12) {
    $bulanBerikutnya = 1;
    $tahunBerikutnya++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender | MINI CAMPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>MINI CAMPUS</h1>
    <p>Kalender Deadline Perkuliahan</p>

    <div class="card">
        <div class="calendar-nav">
            <a href="?bulan=<?= $bulanSebelumnya ?>&tahun=<?= $tahunSebelumnya ?>">← Sebelumnya</a>
            <h2><?= $namaBulan[$bulan] ?> <?= $tahun ?></h2>
            <a href="?bulan=<?= $bulanBerikutnya ?>&tahun=<?= $tahunBerikutnya ?>">Berikutnya →</a>
        </div>

        <div class="calendar">
            <?php foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hari): ?>
                <div class="day"><?= $hari ?></div>
            <?php endforeach; ?>

            <?php for ($i = 1; $i < $hariPertama; $i++): ?>
                <div></div>
            <?php endfor; ?>

            <?php for ($tanggal = 1; $tanggal <= $jumlahHari; $tanggal++): ?>
                <div class="date <?= isset($tugasPerTanggal[$tanggal]) ? 'has-task' : '' ?>">
                    <strong><?= $tanggal ?></strong>

                    <?php if (isset($tugasPerTanggal[$tanggal])): ?>
                        <?php foreach ($tugasPerTanggal[$tanggal] as $t): ?>
                            <span class="task-label">
                                <?= htmlspecialchars($t['nama_tugas']) ?>
                            </span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>
</div>
</body>
</html>

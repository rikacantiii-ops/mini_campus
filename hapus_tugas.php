
<?php
require_once 'config/database.php';

if (!isset($_GET['id'])) {
    die("ID tugas tidak ditemukan.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM tugas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: daftar_tugas.php");
    exit;
} else {
    echo "Gagal menghapus tugas.";
}
?>

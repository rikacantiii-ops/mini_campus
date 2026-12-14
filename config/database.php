
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "mini_campus_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

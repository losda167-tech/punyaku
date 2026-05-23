<?php
// Koneksi database
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) { die("Koneksi gagal: ".mysqli_connect_error()); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>
    <h2>Tambah User</h2>
    <form method="post" action="simpan.php">
        Nama: <input type="text" name="nama" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <input type="submit" value="Simpan">
    </form>
</body>
</html>
<?php
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) { die("Koneksi gagal: ".mysqli_connect_error()); }

$nama = $_POST['nama'];
$email = $_POST['email'];

$sql = "INSERT INTO users (nama,email) VALUES ('$nama','$email')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan. <a href='tampil.php'>Kembali ke daftar</a>";
} else {
    echo "Error: ".mysqli_error($conn);
}

mysqli_close($conn);
?>
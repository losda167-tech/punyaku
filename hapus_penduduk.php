<?php
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) { die("Koneksi gagal: ".mysqli_connect_error()); }

$id = $_GET['id'];

$sql = "DELETE FROM penduduk WHERE id=$id";

if(mysqli_query($conn, $sql)){
    // Menghapus echo dan menggantinya dengan redirect otomatis
    header("location:daftar_konsumen.php?status=sukses_hapus");
    exit(); // Selalu gunakan exit setelah header agar script di bawahnya tidak berjalan
} else {
    // Jika gagal, tetap tampilkan error untuk debugging
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
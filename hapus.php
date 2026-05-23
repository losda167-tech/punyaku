<?php
// 1️⃣ Koneksi ke database
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2️⃣ Ambil id user dari URL
$id = $_GET['id'];

// 3️⃣ Hapus data user berdasarkan id
$sql = "DELETE FROM users WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil dihapus. <a href='tampil.php'>Kembali ke daftar</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// 4️⃣ Tutup koneksi
mysqli_close($conn);
?>
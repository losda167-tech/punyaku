<?php
// 1️⃣ Koneksi ke database
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2️⃣ Ambil data dari form
$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];

// 3️⃣ Update data di database
$sql = "UPDATE users SET nama='$nama', email='$email' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil diupdate. <a href='tampil.php'>Kembali ke daftar</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// 4️⃣ Tutup koneksi
mysqli_close($conn);
?>
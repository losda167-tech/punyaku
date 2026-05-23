<?php
// 1️⃣ Koneksi ke database
$conn = mysqli_connect("localhost","root","","projek1");
if (!$conn) {
    die("Koneksi gagal: ".mysqli_connect_error());
}

// 2️⃣ Ambil id user dari URL (contoh: edit.php?id=1)
$id = $_GET['id'];

// 3️⃣ Ambil data user berdasarkan id
$sql = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);

// 4️⃣ Cek apakah query berhasil
if(!$result){
    die("Query gagal: ".mysqli_error($conn));
}

// 5️⃣ Simpan data user di $row
$row = mysqli_fetch_assoc($result);
?><!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>

    <form method="post" action="update.php">
        <!-- kirim id user secara tersembunyi -->
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>
        Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
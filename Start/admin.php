<?php
include 'config/koneksi.php';

// Data admin
$nama = "Administrator";
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

// Cek apakah username sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "User admin sudah ada!";
    exit;
}

// Simpan ke database
$sql = "INSERT INTO tbl_user
(nama_lengkap, username, password, role)
VALUES
('$nama', '$username', '$password', '$role')";

if (mysqli_query($koneksi, $sql)) {
    echo "Admin berhasil dibuat.<br>";
    echo "Username : admin<br>";
    echo "Password : admin123";
} else {
    echo "Gagal membuat admin : " . mysqli_error($koneksi);
}
?>
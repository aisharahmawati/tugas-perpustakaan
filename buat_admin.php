<!--
Nama: Aisha Rahmawati
NIM: 250102066
Kelas: TI-2C
--->

<?php
//jalankan sekali saja lewat browser, lalu HAPUS file ini!
require_once("koneksi.php");

$username = "admin";
$password = "admin123";
$nama_lengkap = "Administrator";

$sql = "SELECT id FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt); 
$sudah_ada = mysqli_num_rows($hasil) > 0; 
mysqli_stmt_close($stmt);

if ($sudah_ada) {
    echo "User '" . htmlspecialchars($username) . "' sudah ada, akun tidak ditambahkan lagi.";
} else {
    //has pasword, lalu simpan
    $hash = password_hash($password, PASSWORD_DEFAULT); 
    $sql = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

    if (mysqli_stmt_execute($stmt)) { 
        $pesan = "Akun berhasil dibuat. Segera hapus file buat_user.php.";
    } else {
        $pesan = "Gagal membuat akun: " . mysqli_stmt_error($stmt); 
    }
    mysqli_stmt_close($stmt); 
}
mysqli_close($koneksi);

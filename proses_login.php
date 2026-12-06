<!--
Nama: Aisha Rahmawati
NIM: 250102066
Kelas: TI-2C
--->

<?php
session_start(); 
require_once "koneksi.php";

//hanya boleh lewat POST dari tombol login
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["Login"])) {
    header("Location: login.php");
    exit;
}
//ambil input (password tidak di trim)
$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password = isset($_POST["password"]) ? ($_POST["password"]) : "";

//memeriksa jika username atau password kosong
if ($username === "" || $password === "") {
    $_SESSION['login_error'] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

//menampilkan data yang diambil dari form login
echo "Username: " . htmlspecialchars($username) . "<br>";
echo "Password: " . htmlspecialchars($password) . "<br>";

//cari user berdasarkan username
$query = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
$user = null;

if ($stmt) {
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

//verifikasi password (pesan error sengaja dibuat umum)
if ($user && password_verify($password, $user['password'])) {
    //Cegah session fixation
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: data.php");
    exit;
} 
//Login gagal
$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;


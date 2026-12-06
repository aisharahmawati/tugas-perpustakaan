<!--
Nama: Aisha Rahmawati
NIM: 250102066
Kelas: TI-2C
--->

<?php
//taruh di baris pertama setiap halaman yang membutuhkan login
//echo $_SESSION['user_id'];
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?status=harus_login");
    exit;
}
?>
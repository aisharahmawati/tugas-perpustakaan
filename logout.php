<!--
Nama: Aisha Rahmawati
NIM: 250102066
Kelas: TI-2C
--->

<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") { 
    header("Location: data.php");
    exit;
}
//Hapus cookie session (PHPSESSID) di browser.
//session_destroy() hanya menghapus data sesiion di server,
//sedangkan cookie di browser harus dihapus seniri.
$_SESSION = [];

if (ini_get("session.use_cookies")) {       //cek apakah session menggunakan cookie
    $p = session_get_cookie_params();       //ambil pengaturan cookie session
    setcookie(
        session_name(),                     //nama cookie, biasanya PHPSESSID
        '',                                 //isi cookie dikosongkan
        time() - 42000,                     //waktu kadaluarsa di masa lalu, agar cookie dihapus
        $p['path'],                         
        $p['domain'],
        $p['secure'],
        $p['httponly']
    );
}

session_destroy();
header("Location: login.php?status=logout");
exit;
?>
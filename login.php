<!--
Nama: Aisha Rahmawati
NIM: 250102066
Kelas: TI-2C
--->

<?php
session_start();

//jika sudah login, langsung ke halaman data
if (isset($_SESSION['user_id'])) {
    header("Location: data.php");
    exit;
} 

//ambil pesan error (hanya tampil sekali)
$error = isset($_SESSION['login_error']) ?  $_SESSION["login_error"] : "";
unset($_SESSION['login_error']);

$status = isset($_GET['status']) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; } 
        h1 { color: #1f3864; } 
        button { margin-top: 16px; padding: 6px 16px; } 
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32;
            padding: 10px; width: 400px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b;
             padding: 10px; width: 400px; } 
    </style>
</head>
<body>
    <h1>Login</h1>

    <?php if ($error !== "") { ?> 
    <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
    <?php } elseif ($status === "logout") { ?>
    <p class="sukses">Anda berhasil logout.</p> 
    <?php } elseif ($status === "harus_login") { ?> 
    <p class="gagal">Silakan login terlebih dahulu.</p> 
    <?php } ?> 

    <form action="proses_login.php" method="POST">
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" maxlength="50" required autofocus><br>

        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" maxlength="100" required><br>

        <button type="submit" name="Login">Login</button>
    </form>
</body>
</html>
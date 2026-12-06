<!--
Nama: Aisha Rahmawati
NIM: 250102066
Kelas: TI-2C
--->

<?php
session_start();
require_once ("auth.php");
require_once ("koneksi.php");

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id, no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; } 
        h1 { color: #1f3864; }
        table { border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #999; padding: 6px 12px; text-align: left; } 
        th { background: #1f3864; color: #fff; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
        form.inline { display: inline; } 
    </style>
</head>
<body>
    <h1>Data Anggota Perpustakaan</h1>
    <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></p>
        <a href="form_anggota.php">Tambah Anggota</a>
        <form action="logout.php" method="POST" style="display:inline;"
            onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit">Logout</button>
    </form>

    <?php if ($status === "terhapus") { ?>
        <p class="sukses">Data anggota berhasil dihapus.</p>
    <?php } elseif ($status === "diubah") { ?>
        <p class="sukses">Data anggota berhasil diperbarui.</p>
    <?php } ?>

    <table border= "1">
        <tr>
            <th>No</th>
            <th>Nomor Anggota</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Nomor HP</th>
            <th>Jenis Anggota</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
                <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
                <td><?php echo htmlspecialchars($baris["email"]); ?></td>
                <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
                <td><?php echo htmlspecialchars($baris["jenis_anggota"]); ?></td>
                <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>

                <td>
                    <a href="edit_anggota.php?id=<?= (int) $baris["id"]; ?>">
                        Edit
                    </a>
                    <form class="inline" action="hapus_anggota.php" method="post"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <a href="form_anggota.php">Kembali ke formulir</a>
    <?php
    mysqli_free_result($hasil);
    mysqli_close($koneksi);
    ?>
</body>
</html>
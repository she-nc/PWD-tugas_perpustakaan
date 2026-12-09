<?php
require_once "auth.php";
include 'koneksi.php';
$sql = "select * from anggota";
$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>
<p>Jumlah Anggota: <?php echo $jumlah; ?></p>
<table>
    <table border="1" cellspacing="0" cellpadding="8">
    <tr>
        <th>No</th>
        <th>No Anggota</th>
        <th>Nama Lengkap</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($baris["no_anggota"]); ?></td>
        <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
        <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
        <td>
            <a href="edit_anggota.php?id=<?php echo (int) $baris['id']; ?>">Edit</a>
            <a href="detail.php?id=<?php echo (int) $baris["id"]; ?>">Detail</a>
            
            <form action="hapus_anggota.php" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
    <input type="hidden" name="id" value="<?php echo (int) $baris['id']; ?>">
    <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<form action="logout.php" method="POST" style="display:inline;"
            onsubmit="return confirm('Yakin ingin logout?');">
              <button type="submit">Logout</button>
             </form>
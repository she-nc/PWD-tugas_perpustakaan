<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

$query = "SELECT * FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Data anggota tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
    </style>
</head>
<body>
    <h1>Edit Anggota Perpustakaan</h1>

    <form action="proses_update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?php echo $data['no_anggota']; ?>">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo $data['nama_lengkap']; ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo $data['email']; ?>">

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?php echo $data['no_hp']; ?>">

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa" <?php if ($data['jenis_anggota'] === 'Mahasiswa') echo 'selected'; ?>>Mahasiswa</option>
            <option value="Dosen" <?php if ($data['jenis_anggota'] === 'Dosen') echo 'selected'; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?php if ($data['jenis_anggota'] === 'Tenaga Kependidikan') echo 'selected'; ?>>Tenaga Kependidikan</option>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"><?php echo $data['alamat']; ?></textarea>

        <br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
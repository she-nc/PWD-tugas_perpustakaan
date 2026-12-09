<?php
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if ($status === 'gagal'): ?>
        <p style="color: red;">Username atau password salah.</p>
    <?php elseif ($status === 'kosong'): ?>
        <p style="color: red;">Username dan password wajib diisi.</p>
    <?php elseif ($status === 'logout'): ?>
        <p style="color: green;">Anda berhasil logout.</p>
    <?php elseif ($status === 'harus_login'): ?>
        <p style="color: red;">Silakan login terlebih dahulu.</p>
    <?php endif; ?>

    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" maxlength="50" required autofocus>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" maxlength="100" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>
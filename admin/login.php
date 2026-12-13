<?php
require_once __DIR__ . '/../includes/init.php';

if (is_admin()) {
    redirect('index.php');
}

$error = '';
$input = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_valid()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (($_SESSION['blokir_sampai'] ?? 0) > time()) {
        $error = 'Terlalu banyak percobaan login. Coba lagi dalam beberapa menit.';
    } elseif ($input === '' || $password === '') {
        $error = 'Username/email dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, nama_lengkap, password FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $input, $input);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // cegah session fixation
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['is_admin'] = true;
            unset($_SESSION['gagal_login'], $_SESSION['blokir_sampai']);
            redirect('index.php');
        }

        // Pesan sengaja dibuat umum agar tidak membocorkan apakah username ada
        $error = 'Username/email atau password salah.';
        $_SESSION['gagal_login'] = ($_SESSION['gagal_login'] ?? 0) + 1;
        if ($_SESSION['gagal_login'] >= 5) {
            $_SESSION['blokir_sampai'] = time() + 300;
            $_SESSION['gagal_login'] = 0;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin | Pulau Beras Basah</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">
    <main class="login-box">
        <h1>Login Admin</h1>
        <p class="muted">Pulau Beras Basah</p>

        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

        <form method="post" class="form-card plain" autocomplete="off">
            <?= csrf_field() ?>
            <label for="username">Username / Email</label>
            <input type="text" id="username" name="username" required autofocus value="<?= e($input) ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn full">Masuk</button>
        </form>
        <p class="center"><a href="../index.php">← Kembali ke website</a></p>
    </main>
</body>
</html>

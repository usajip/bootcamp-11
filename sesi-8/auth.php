<?php
require __DIR__ . '/transaction-common.php';

$destination = $_SESSION['after_login'] ?? 'cart.php';
if (!in_array($destination, ['cart.php', 'orders.php', 'checkout.php?source=direct', 'checkout.php?source=cart'], true)) {
    $destination = 'cart.php';
}
if (isset($_SESSION['user_id'])) {
    redirect($destination);
}
$error = '';
$mode = ($_POST['mode'] ?? $_GET['mode'] ?? '') === 'register' ? 'register' : 'login';
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Masukkan email yang valid dan password 8–72 byte.';
    } elseif ($mode === 'register' && ($name === '' || !preg_match('/^.{1,100}$/us', $name))) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif ($mode === 'register') {
        try {
            $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $userId = (int) $pdo->lastInsertId();
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            $error = 'Email sudah terdaftar.';
        }
    } else {
        $statement = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch();
        if (!$user || !$user['password_hash'] || !password_verify($password, $user['password_hash'])) {
            $error = 'Email atau password salah.';
        } else {
            $userId = (int) $user['id'];
        }
    }
    if ($error === '') {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        unset($_SESSION['after_login']);
        redirect($destination);
    }
}
pageStart($mode === 'register' ? 'Registrasi' : 'Login');
?>
<div class="card border-0 shadow-sm" style="max-width: 500px"><div class="card-body p-4">
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= h($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrfField() ?><input type="hidden" name="mode" value="<?= h($mode) ?>">
        <?php if ($mode === 'register'): ?>
            <label class="form-label" for="name">Nama</label><input class="form-control mb-3" id="name" name="name" maxlength="100" required value="<?= h($name) ?>">
        <?php endif; ?>
        <label class="form-label" for="email">Email</label><input class="form-control mb-3" id="email" name="email" type="email" maxlength="100" required value="<?= h($email) ?>">
        <label class="form-label" for="password">Password (minimal 8 karakter)</label><input class="form-control mb-3" id="password" name="password" type="password" minlength="8" maxlength="72" required>
        <button class="btn btn-primary"><?= $mode === 'register' ? 'Daftar' : 'Login' ?></button>
    </form>
    <p class="mt-3 mb-0"><?php if ($mode === 'register'): ?>Sudah punya akun? <a href="auth.php">Login</a><?php else: ?>Belum punya akun? <a href="auth.php?mode=register">Registrasi</a><?php endif; ?></p>
</div></div>
<?php pageEnd(); ?>

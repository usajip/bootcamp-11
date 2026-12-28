<?php

session_start();

set_exception_handler(static function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    exit('Terjadi kesalahan pada server. Silakan coba lagi.');
});

require __DIR__ . '/db_connection.php';

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function token(): string
{
    return $_SESSION['transaction_token'] ??= bin2hex(random_bytes(32));
}

function checkPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan.');
    }
    $value = $_POST['token'] ?? '';
    if (!is_string($value) || !hash_equals(token(), $value)) {
        http_response_code(403);
        exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}

function redirect(string $path): void
{
    header('Location: ' . $path, true, 303);
    exit;
}

function requireLogin(string $destination): void
{
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['after_login'] = $destination;
        redirect('auth.php');
    }
}

function isAdmin(PDO $pdo, bool $lock = false): bool
{
    $statement = $pdo->prepare('SELECT is_admin FROM users WHERE id = ?' . ($lock ? ' FOR SHARE' : ''));
    $statement->execute([$_SESSION['user_id']]);
    return (int) $statement->fetchColumn() === 1;
}

function positiveInt($value): ?int
{
    $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    return $number === false ? null : $number;
}

function cents(string $price): int
{
    if (!preg_match('/^(\d{1,10})\.(\d{2})$/D', $price, $matches)) {
        throw new RuntimeException('Harga produk tidak valid.');
    }
    return (int) $matches[1] * 100 + (int) $matches[2];
}

function money(int $value): string
{
    return 'Rp ' . number_format($value / 100, $value % 100 ? 2 : 0, ',', '.');
}

function pageStart(string $title): void
{
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . ' - NusaStore</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>';
    echo '<body class="bg-light"><nav class="navbar bg-white border-bottom mb-4"><div class="container"><a class="navbar-brand fw-bold" href="index.php">NusaStore</a><div class="d-flex align-items-center gap-3"><a href="orders.php">Pesanan</a><a href="cart.php">Keranjang</a>';
    if (isset($_SESSION['user_id'])) {
        echo '<form method="post" action="logout.php">' . csrfField() . '<button class="btn btn-outline-secondary btn-sm">Logout</button></form>';
    }
    echo '</div></div></nav>';
    echo '<main class="container pb-5"><h1 class="h3 mb-4">' . h($title) . '</h1>';
}

function pageEnd(): void
{
    echo '</main></body></html>';
}

function csrfField(): string
{
    return '<input type="hidden" name="token" value="' . h(token()) . '">';
}

function cartProducts(PDO $pdo, array $cart, bool $lock = false): array
{
    if (!$cart) {
        return [];
    }
    $ids = array_keys($cart);
    sort($ids, SORT_NUMERIC);
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $statement = $pdo->prepare("SELECT id, name, price, quantity FROM products WHERE id IN ($marks) ORDER BY id" . ($lock ? ' FOR UPDATE' : ''));
    $statement->execute($ids);
    return $statement->fetchAll();
}

<?php

session_start();

set_exception_handler(function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    exit('Terjadi kesalahan pada server. Silakan coba lagi.');
});

require __DIR__ . '/../db_connection.php';

function escape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fail(int $status, string $message): void
{
    http_response_code($status);
    exit(escape($message));
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        fail(405, 'Metode tidak diizinkan.');
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        fail(403, 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
    }
}

function positiveId($value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fail(400, 'ID tidak valid.');
    }

    return $id;
}

function productInput(PDO $pdo): array
{
    foreach (['name', 'description', 'price', 'quantity', 'category_id'] as $field) {
        if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
            fail(400, 'Data produk tidak lengkap.');
        }
    }

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);
    $category = trim($_POST['category_id']);

    if ($name === '' || !preg_match('/^.{1,150}$/us', $name)) {
        fail(400, 'Nama produk wajib diisi dan maksimal 150 karakter.');
    }
    if (strlen($description) > 65535) {
        fail(400, 'Deskripsi terlalu panjang.');
    }
    if (!preg_match('/^\d{1,10}$/D', $price)) {
        fail(400, 'Harga harus berupa bilangan bulat nonnegatif dengan maksimal 10 digit.');
    }
    if (!preg_match('/^\d+$/D', $quantity) ||
        filter_var($quantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]) === false) {
        fail(400, 'Stok harus berupa bilangan bulat antara 0 dan 2147483647.');
    }

    $categoryId = null;
    if ($category !== '') {
        $categoryId = positiveId($category);
        $statement = $pdo->prepare('SELECT id FROM category WHERE id = ?');
        $statement->execute([$categoryId]);
        if (!$statement->fetch()) {
            fail(400, 'Kategori tidak ditemukan.');
        }
    }

    return [$name, $description !== '' ? $description : null, null, $price, (int) $quantity, $categoryId];
}

function uploadProductImage(): ?string
{
    $file = $_FILES['image'] ?? null;
    if ($file === null || (isset($file['error']) && $file['error'] === UPLOAD_ERR_NO_FILE)) {
        return null;
    }
    if (!is_array($file) || !isset($file['error'], $file['tmp_name'], $file['size']) ||
        !is_int($file['error']) || !is_string($file['tmp_name']) || !is_int($file['size'])) {
        fail(400, 'Data unggahan gambar tidak valid.');
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > 1 * 1024 * 1024) {
        fail(400, 'Ukuran gambar maksimal 1 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        fail(400, 'Gambar gagal diunggah. Silakan coba lagi.');
    }

    $types = [
        IMAGETYPE_JPEG => ['image/jpeg', 'jpg'],
        IMAGETYPE_PNG => ['image/png', 'png'],
        IMAGETYPE_GIF => ['image/gif', 'gif'],
        IMAGETYPE_WEBP => ['image/webp', 'webp'],
    ];
    $image = @getimagesize($file['tmp_name']);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($image === false || !isset($types[$image[2]]) || $mime !== $types[$image[2]][0]) {
        fail(400, 'Gambar harus berupa file JPG, PNG, GIF, atau WebP yang valid.');
    }

    $directory = __DIR__ . '/../uploads/products';
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        fail(500, 'Direktori unggahan tidak dapat dibuat.');
    }
    $path = 'uploads/products/' . bin2hex(random_bytes(16)) . '.' . $types[$image[2]][1];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path)) {
        fail(500, 'Gambar tidak dapat disimpan.');
    }

    return $path;
}

function isProductUpload(?string $path): bool
{
    return $path !== null && preg_match('~^uploads/products/[a-f0-9]{32}\.(jpg|png|gif|webp)$~D', $path) === 1;
}

function removeProductImage(PDO $pdo, ?string $path): void
{
    if (!isProductUpload($path)) {
        return;
    }
    $statement = $pdo->prepare('SELECT 1 FROM products WHERE image = ? LIMIT 1');
    $statement->execute([$path]);
    if ($statement->fetch()) {
        return;
    }
    $file = __DIR__ . '/../' . $path;
    if (is_file($file) && !unlink($file)) {
        error_log('Gagal menghapus gambar produk: ' . $path);
    }
}

function redirectToProducts(string $message): void
{
    header('Location: ../product-page/index.php?status=' . urlencode($message), true, 303);
    exit;
}

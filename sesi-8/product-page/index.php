<?php
require __DIR__ . '/../crud-product-process/read.php';

$messages = [
    'created' => 'Produk berhasil ditambahkan.',
    'updated' => 'Produk berhasil diperbarui.',
    'deleted' => 'Produk berhasil dihapus.',
];
$status = $_GET['status'] ?? '';
$message = is_string($status) ? ($messages[$status] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container py-4">
    <h1>Data Produk</h1>
    <?php if ($message !== ''): ?>
        <div class="alert alert-success" role="status"><?= escape($message) ?></div>
    <?php endif; ?>
    <a class="btn btn-primary mb-3" href="create.php">Tambah Produk</a>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
            <tr><th>Nama</th><th>Deskripsi</th><th>Gambar</th><th>Harga</th><th>Stok</th><th>Kategori</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= escape($product['name']) ?></td>
                    <td><?= escape($product['description'] ?? '-') ?></td>
                    <td>
                        <?php if (isProductUpload($product['image'])): ?>
                            <img src="../<?= escape($product['image']) ?>" alt="<?= escape($product['name']) ?>" style="max-width: 100px; max-height: 100px">
                        <?php else: ?>
                            <?= escape($product['image'] ?? '-') ?>
                        <?php endif; ?>
                    </td>
                    <td><?= escape($product['price']) ?></td>
                    <td><?= escape($product['quantity']) ?></td>
                    <td><?= escape($product['category_name'] ?? '-') ?></td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="update.php?id=<?= escape($product['id']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="../crud-product-process/delete.php" onsubmit="return confirm('Hapus produk ini?')">
                            <input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= escape($product['id']) ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$products): ?>
                <tr><td colspan="7">Belum ada produk.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
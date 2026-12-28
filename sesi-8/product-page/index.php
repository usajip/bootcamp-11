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
    <form method="get" class="row g-2 align-items-end mb-3">
        <div class="col-md-5">
            <label class="form-label" for="search">Cari produk</label>
            <input class="form-control" type="search" id="search" name="search" value="<?= escape($search) ?>" placeholder="Nama atau deskripsi produk">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="category">Kategori</label>
            <select class="form-select" id="category" name="category">
                <option value="">Semua kategori</option>
                <option value="none" <?= $category === 'none' ? 'selected' : '' ?>>Tanpa kategori</option>
                <?php foreach ($categories as $item): ?>
                    <option value="<?= escape($item['id']) ?>" <?= $category === (string) $item['id'] ? 'selected' : '' ?>><?= escape($item['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-auto">
            <button class="btn btn-primary" type="submit">Cari</button>
            <a class="btn btn-outline-secondary" href="index.php">Reset</a>
        </div>
    </form>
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
                <tr><td colspan="7"><?= $search !== '' || $category !== '' ? 'Tidak ada produk yang sesuai.' : 'Belum ada produk.' ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <nav class="d-flex flex-wrap align-items-center gap-3" aria-label="Navigasi halaman produk">
        <span>Halaman <?= $page ?> dari <?= $totalPages ?> (<?= $totalProducts ?> produk)</span>
        <?php if ($page > 1): ?>
            <a class="btn btn-outline-primary" href="?<?= escape(http_build_query(['search' => $search, 'category' => $category, 'page' => $page - 1])) ?>">Sebelumnya</a>
        <?php endif; ?>
        <?php if ($page < $totalPages): ?>
            <a class="btn btn-outline-primary" href="?<?= escape(http_build_query(['search' => $search, 'category' => $category, 'page' => $page + 1])) ?>">Berikutnya</a>
        <?php endif; ?>
    </nav>
</main>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container py-4">
    <h1><?= escape($title) ?></h1>
    <form method="post" action="<?= escape($action) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= escape(csrfToken()) ?>">
        <?php if (isset($product['id'])): ?>
            <input type="hidden" name="id" value="<?= escape($product['id']) ?>">
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label" for="name">Nama produk</label>
            <input class="form-control" id="name" name="name" maxlength="150" value="<?= escape($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Deskripsi</label>
            <textarea class="form-control" id="description" name="description"><?= escape($product['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label" for="image">Gambar produk</label>
            <input class="form-control" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
            <div class="form-text">JPG, PNG, GIF, atau WebP; maksimal 2 MB. Kosongkan untuk mempertahankan gambar saat ini.</div>
            <?php if (isProductUpload($product['image'] ?? null)): ?>
                <img class="img-thumbnail mt-2" src="../<?= escape($product['image']) ?>" alt="Gambar produk saat ini" style="max-width: 150px">
            <?php elseif (!empty($product['image'])): ?>
                <div class="form-text">Gambar saat ini: <?= escape($product['image']) ?></div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="price">Harga</label>
            <?php 
                $product['price'] = isset($product['price']) ? (int) $product['price'] : 0;
             ?>
            <input class="form-control" type="number" id="price" name="price" min="0" max="9999999999" value="<?= escape($product['price']) ?>" required>
        </div>
        <script>
            {
                const price = document.getElementById('price');
                const validatePrice = () => {
                    price.setCustomValidity('');
                    if (!price.validity.valid) {
                        price.setCustomValidity('Masukkan harga berupa bilangan bulat antara 0 dan 9999999999.');
                    }
                };
                price.addEventListener('input', validatePrice);
                price.addEventListener('invalid', validatePrice);
            }
        </script>
        <div class="mb-3">
            <label class="form-label" for="quantity">Stok</label>
            <input class="form-control" type="number" id="quantity" name="quantity" min="0" max="2147483647" step="1" value="<?= escape($product['quantity']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="category_id">Kategori</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="">Tanpa kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= escape($category['id']) ?>" <?= (string) $product['category_id'] === (string) $category['id'] ? 'selected' : '' ?>><?= escape($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="index.php">Batal</a>
    </form>
</main>
</body>
</html>

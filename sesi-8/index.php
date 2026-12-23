<?php
try {
    require __DIR__ . '/db_connection.php';
    $rows = $pdo->query(
        'SELECT p.id, p.name, p.description, p.image, p.price, p.category_id, c.name AS category
         FROM products p LEFT JOIN category c ON c.id = p.category_id ORDER BY p.id'
    )->fetchAll();
    $products = array_map(static function (array $row): array {
        $image = $row['image'];
        return [
            'id' => (int) $row['id'],
            'name' => $row['name'],
            'description' => $row['description'] ?? '',
            'category' => $row['category'] ?? 'Tanpa kategori',
            'categoryKey' => $row['category_id'] === null ? 'none' : 'category-' . $row['category_id'],
            'image' => is_string($image) && preg_match('~^uploads/products/[a-f0-9]{32}\.(jpg|png|gif|webp)$~D', $image)
                ? $image : 'product-placeholder.svg',
            'price' => $row['price'],
        ];
    }, $rows);
    $catalogJson = json_encode($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
} catch (PDOException | JsonException $exception) {
    error_log((string) $exception);
    http_response_code(500);
    exit('Katalog tidak dapat dimuat. Silakan coba lagi.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaStore - Katalog Toko Online Modern</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../sesi-5/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom">
        <div class="container">
            <a class="navbar-brand fs-4 d-flex align-items-center gap-2" href="#">
                <i class="bi bi-bag-check-fill"></i>
                <span>NusaStore</span>
            </a>
            
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-primary position-relative rounded-pill px-3 py-2" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas">
                    <i class="bi bi-cart3 me-1"></i>
                    <span class="d-none d-sm-inline">Keranjang</span>
                    <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        0
                    </span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container pb-5">
        
        <!-- Hero Banner -->
        <section class="hero-section">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-primary mb-2 px-3 py-2 rounded-pill">Koleksi Pilihan</span>
                    <h1 class="display-6 fw-bold mb-2">Temukan Produk Terbaik untuk Kebutuhan Anda</h1>
                    <p class="text-light opacity-75 mb-0">Temukan produk pilihan dari berbagai kategori untuk kebutuhan Anda.</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="d-inline-block bg-white bg-opacity-10 rounded-4 p-3 text-start border border-white border-opacity-10">
                        <div class="small text-uppercase opacity-75">Total Katalog</div>
                        <div class="fs-3 fw-bold"><span id="totalCatalogCount"><?= count($products) ?></span> Produk Tersedia</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Filter, Search & Sort Controls -->
        <section class="control-panel">
            <div class="row g-3 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0 border-end-0" placeholder="Cari nama produk atau deskripsi..." aria-label="Cari produk">
                        <button class="btn btn-outline-secondary border-start-0 rounded-end-pill d-none" type="button" id="clearSearchBtn" title="Hapus pencarian">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Category Dropdown (Mobile/Tablet friendly) & Sort Dropdown -->
                <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                    <select id="categorySelect" class="form-select rounded-pill" aria-label="Filter Kategori">
                        <option value="all">Semua Kategori</option>
                        <!-- Opsi kategori akan diisi via JS -->
                    </select>
                </div>

                <div class="col-12 col-sm-6 col-md-3 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted rounded-start-pill ps-3">
                            <i class="bi bi-sort-down"></i>
                        </span>
                        <select id="sortSelect" class="form-select rounded-end-pill" aria-label="Urutkan Harga">
                            <option value="default">Urutkan: Rekomendasi</option>
                            <option value="price-asc">Harga: Termurah ke Termahal</option>
                            <option value="price-desc">Harga: Termahal ke Termurah</option>
                            <option value="name-asc">Nama: A - Z</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Quick Category Pills -->
            <div class="mt-3 pt-2 border-top">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <small class="text-muted fw-semibold">Filter Cepat Kategori:</small>
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center gap-1">
                            <small class="text-muted">Tampilkan:</small>
                            <select id="itemsPerPageSelect" class="form-select form-select-sm rounded-pill" style="width: auto;" aria-label="Produk per halaman">
                                <option value="8">8</option>
                                <option value="12" selected>12</option>
                                <option value="24">24</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                        <small class="text-muted">Menampilkan <strong id="showingCount" class="text-dark">0</strong> dari <strong id="totalFilteredCount" class="text-dark"><?= count($products) ?></strong> produk</small>
                    </div>
                </div>
                <div id="categoryPillsContainer" class="category-pills">
                    <!-- Tombol pill kategori dirender via JS -->
                </div>
            </div>
        </section>

        <!-- Product Grid -->
        <section>
            <div id="productGrid" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <!-- Kartu produk akan dirender di sini oleh JavaScript -->
            </div>

            <!-- Pagination Controls -->
            <nav id="paginationWrapper" class="mt-5 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" aria-label="Navigasi Halaman Produk">
                <div class="text-muted small" id="paginationInfo">
                    Halaman 1
                </div>
                <ul id="paginationList" class="pagination mb-0 flex-wrap justify-content-center">
                    <!-- Tombol pagination dirender via JS -->
                </ul>
            </nav>

            <!-- Empty State (Jika pencarian/filter tidak ditemukan) -->
            <div id="emptyState" class="text-center py-5 d-none">
                <div class="bg-white rounded-4 p-5 border shadow-sm mx-auto" style="max-width: 480px;">
                    <i class="bi bi-search display-1 text-muted opacity-50 mb-3 d-block"></i>
                    <h4 class="fw-bold">Produk Tidak Ditemukan</h4>
                    <p class="text-muted mb-4">Maaf, tidak ada produk yang sesuai dengan kata kunci atau filter kategori yang Anda pilih.</p>
                    <button id="resetAllBtn" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter & Pencarian
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top py-4 mt-auto">
        <div class="container text-center text-muted small">
            <p class="mb-0">&copy; 2026 NusaStore Katalog Online. Dibangun dengan Bootstrap 5 & JavaScript.</p>
        </div>
    </footer>

    <!-- Modal Detail Produk -->
    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <span id="modalCategory" class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Kategori</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <img id="modalImage" src="" alt="Product Image" class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 320px;">
                        </div>
                        <div class="col-md-6">
                            <h3 id="modalTitle" class="fw-bold mb-2">Nama Produk</h3>
                            <h4 id="modalPrice" class="text-primary fw-bold mb-3">Rp 0</h4>
                            <p id="modalDescription" class="text-muted mb-4">Deskripsi lengkap produk.</p>
                            <div class="d-grid gap-2">
                                <button id="modalAddToCartBtn" type="button" class="btn btn-primary btn-lg rounded-pill">
                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offcanvas Keranjang Belanja -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel">
                <i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div id="cartItemsList" class="flex-grow-1 overflow-auto">
                <p class="text-muted text-center my-5">Keranjang belanja masih kosong.</p>
            </div>
            <div class="border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Belanja:</span>
                    <span id="cartTotalPrice" class="fs-5 fw-bold text-primary">Rp 0</span>
                </div>
                <button id="checkoutBtn" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold" disabled>
                    Simulasi Checkout
                </button>
                <p class="text-muted small mt-2 mb-0">Checkout ini hanya simulasi dan tidak menyimpan pesanan.</p>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast align-items-center text-bg-dark border-0 rounded-3" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    Produk ditambahkan ke keranjang!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script type="application/json" id="catalogData"><?= $catalogJson ?></script>
    <script src="catalog.js"></script>
</body>
</html>
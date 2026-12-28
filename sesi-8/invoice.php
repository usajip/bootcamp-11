<?php
require __DIR__ . '/transaction-common.php';
requireLogin('orders.php');
$id = positiveInt($_GET['id'] ?? null);
if (!$id) {
    http_response_code(400);
    exit('Invoice tidak valid.');
}
$admin = isAdmin($pdo);
$statement = $pdo->prepare('SELECT order_number, total_price, date_time, status, phone, address FROM orders WHERE id = ?' . ($admin ? '' : ' AND user_id = ?'));
$statement->execute($admin ? [$id] : [$id, $_SESSION['user_id']]);
$order = $statement->fetch();
if (!$order) {
    http_response_code(404);
    exit('Invoice tidak ditemukan.');
}
$statement = $pdo->prepare('SELECT p.name, oi.quantity, oi.price FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ? ORDER BY oi.id');
$statement->execute([$id]);
$items = $statement->fetchAll();
pageStart('Invoice');
?>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p><strong>Nomor:</strong> <?= h($order['order_number']) ?><br><strong>Tanggal:</strong> <?= h($order['date_time']) ?><br><strong>Status:</strong> <?= h($order['status']) ?></p>
    <?php if ($order['phone'] !== null && $order['address'] !== null): ?>
        <p><strong>Nomor telepon:</strong> <?= h($order['phone']) ?><br><strong>Alamat pengiriman:</strong><br><?= nl2br(h($order['address'])) ?></p>
    <?php endif; ?>
    <?php foreach ($items as $item): ?>
        <div class="d-flex justify-content-between border-bottom py-2"><span><?= h($item['name']) ?> &times; <?= (int) $item['quantity'] ?></span><span><?= h(money(cents($item['price']) * (int) $item['quantity'])) ?></span></div>
    <?php endforeach; ?>
    <p class="fw-bold mt-3">Total: <?= h(money(cents($order['total_price']))) ?></p>
    <p class="text-muted">Pembayaran belum terintegrasi.</p>
    <p><a href="orders.php">Kembali ke daftar pesanan</a></p>
    <!-- Tombol konfirmasi pesanan menggunakan WA -->
    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
        <a href="https://api.whatsapp.com/send/?phone=6281234567890&text=Konfirmasi%20pesanan%20<?= h($order['order_number']) ?>" class="btn btn-success" target="_blank">Konfirmasi Pesanan via WA</a>
        <a href="index.php" class="btn btn-primary">Kembali ke katalog</a>
    </div>
</div>
<?php pageEnd(); ?>

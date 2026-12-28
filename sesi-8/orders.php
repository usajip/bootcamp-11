<?php
require __DIR__ . '/transaction-common.php';
requireLogin('orders.php');

$admin = isAdmin($pdo);
$nextStatus = ['pending' => 'paid', 'paid' => 'shipped', 'shipped' => 'delivered'];
$labels = ['pending' => 'Menunggu pembayaran', 'paid' => 'Dibayar', 'shipped' => 'Dikirim', 'delivered' => 'Selesai', 'cancelled' => 'Dibatalkan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $id = positiveInt($_POST['id'] ?? null);
    $action = $_POST['action'] ?? '';
    $expectedStatus = $_POST['expected_status'] ?? '';
    if (!$id || !in_array($action, ['cancel', 'advance', 'delete'], true) || !is_string($expectedStatus) ||
        ($expectedStatus !== '' && !isset($labels[$expectedStatus]))) {
        http_response_code(400);
        exit('Tindakan pesanan tidak valid.');
    }

    $pdo->beginTransaction();
    try {
        $admin = isAdmin($pdo, true);
        if (!$admin && $action !== 'cancel') {
            $pdo->rollBack();
            http_response_code(403);
            exit('Anda tidak berhak mengubah pesanan ini.');
        }
        $statement = $pdo->prepare('SELECT id, user_id, status FROM orders WHERE id = ? FOR UPDATE');
        $statement->execute([$id]);
        $order = $statement->fetch();
        if (!$order || (!$admin && (int) $order['user_id'] !== (int) $_SESSION['user_id'])) {
            $pdo->rollBack();
            http_response_code(404);
            exit('Pesanan tidak ditemukan.');
        }
        if (($order['status'] ?? '') !== $expectedStatus ||
            ($action === 'cancel' && $order['status'] !== 'pending') ||
            ($action === 'advance' && !isset($nextStatus[$order['status']]))) {
            $pdo->rollBack();
            http_response_code(409);
            exit('Status pesanan telah berubah atau tindakan tidak diizinkan. Muat ulang halaman.');
        }

        if ($action === 'cancel' || ($action === 'delete' && $order['status'] !== 'cancelled')) {
            $statement = $pdo->prepare('SELECT product_id, SUM(quantity) AS quantity FROM order_items WHERE order_id = ? GROUP BY product_id ORDER BY product_id');
            $statement->execute([$id]);
            $items = $statement->fetchAll();
            $stockQuery = $pdo->prepare('SELECT quantity FROM products WHERE id = ? FOR UPDATE');
            $restoreStock = $pdo->prepare('UPDATE products SET quantity = quantity + ? WHERE id = ?');
            foreach ($items as $item) {
                $stockQuery->execute([$item['product_id']]);
                $stock = $stockQuery->fetchColumn();
                $quantity = (int) $item['quantity'];
                if ($stock === false || (int) $stock < 0 || $quantity < 1 || $quantity > 2147483647 - (int) $stock) {
                    $pdo->rollBack();
                    http_response_code(409);
                    exit('Stok produk tidak dapat dikembalikan. Periksa data dan kapasitas stok.');
                }
                $restoreStock->execute([$quantity, $item['product_id']]);
            }
        }

        if ($action === 'delete') {
            $statement = $pdo->prepare('DELETE FROM order_items WHERE order_id = ?');
            $statement->execute([$id]);
            $statement = $pdo->prepare('DELETE FROM orders WHERE id = ?');
            $statement->execute([$id]);
            $message = 'Pesanan berhasil dihapus.';
        } else {
            $status = $action === 'cancel' ? 'cancelled' : $nextStatus[$order['status']];
            $statement = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
            $statement->execute([$status, $id]);
            $message = $action === 'cancel' ? 'Pesanan dibatalkan dan stok dikembalikan.' : 'Status pesanan berhasil diperbarui.';
        }
        $pdo->commit();
        $_SESSION['order_message'] = $message;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
    redirect('orders.php');
}

$statement = $pdo->prepare('SELECT o.id, o.order_number, o.total_price, o.date_time, o.status, u.name AS customer
    FROM orders o JOIN users u ON u.id = o.user_id' . ($admin ? '' : ' WHERE o.user_id = ?') . ' ORDER BY o.id DESC');
$statement->execute($admin ? [] : [$_SESSION['user_id']]);
$orders = $statement->fetchAll();
$message = $_SESSION['order_message'] ?? '';
unset($_SESSION['order_message']);
pageStart($admin ? 'Kelola Pesanan' : 'Pesanan Saya');
?>
<?php if ($message): ?><div class="alert alert-success" role="status"><?= h($message) ?></div><?php endif; ?>
<?php if (!$orders): ?>
    <p>Belum ada pesanan. <a href="index.php">Lihat produk</a></p>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h2 class="h5"><?= h($order['order_number']) ?></h2>
            <?php if ($admin): ?><p class="mb-1">Pembeli: <?= h($order['customer']) ?></p><?php endif; ?>
            <p class="mb-1">Tanggal: <?= h($order['date_time']) ?></p>
            <p class="mb-1">Status: <?= h($labels[$order['status'] ?? ''] ?? 'Tidak diketahui') ?></p>
            <p>Total: <?= h(money(cents($order['total_price']))) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary btn-sm" href="invoice.php?id=<?= (int) $order['id'] ?>">Detail / Invoice</a>
                <?php if ($order['status'] === 'pending'): ?>
                    <form method="post" onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?')">
                        <?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                        <input type="hidden" name="expected_status" value="<?= h($order['status']) ?>">
                        <button class="btn btn-outline-warning btn-sm" name="action" value="cancel">Batalkan</button>
                    </form>
                <?php endif; ?>
                <?php if ($admin && isset($nextStatus[$order['status']])): ?>
                    <form method="post">
                        <?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                        <input type="hidden" name="expected_status" value="<?= h($order['status']) ?>">
                        <button class="btn btn-primary btn-sm" name="action" value="advance">Tandai <?= h($labels[$nextStatus[$order['status']]]) ?></button>
                    </form>
                <?php endif; ?>
                <?php if ($admin): ?>
                    <form method="post" onsubmit="return confirm('Hapus pesanan ini secara permanen? Stok akan dikembalikan jika belum dibatalkan.')">
                        <?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                        <input type="hidden" name="expected_status" value="<?= h($order['status']) ?>">
                        <button class="btn btn-outline-danger btn-sm" name="action" value="delete">Hapus</button>
                    </form>
                <?php endif; ?>
            </div>
        </div></div>
    <?php endforeach; ?>
<?php endif; pageEnd(); ?>

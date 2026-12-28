<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../db_connection.php';
$db = 'nusastore_test_' . bin2hex(random_bytes(6));
$created = false;
$server = null;
$cookie1 = tempnam(sys_get_temp_dir(), 'nusa-test-');
$cookie2 = tempnam(sys_get_temp_dir(), 'nusa-test-');
$cookie3 = tempnam(sys_get_temp_dir(), 'nusa-test-');
$listener = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
if (!$listener) {
    throw new RuntimeException($errstr);
}
$address = stream_socket_get_name($listener, false);
$port = (int) substr(strrchr($address, ':'), 1);
fclose($listener);

function request(string $path, string $cookie, ?array $post = null): array
{
    global $port;
    $curl = curl_init('http://127.0.0.1:' . $port . '/sesi-8/' . $path);
    curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_COOKIEFILE => $cookie, CURLOPT_COOKIEJAR => $cookie]);
    if ($post !== null) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $response = curl_exec($curl);
    if ($response === false) {
        throw new RuntimeException(curl_error($curl));
    }
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);
    return [$status, $response];
}

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "OK: $message\n";
}

function getToken(string $body): string
{
    if (!preg_match('/name="token" value="([^"]+)"/', $body, $matches)) {
        throw new RuntimeException('Token missing');
    }
    return $matches[1];
}

try {
    $pdo->exec("CREATE DATABASE `$db` CHARACTER SET utf8mb4");
    $created = true;
    $pdo->exec("USE `$db`");
    $pdo->exec('CREATE TABLE category (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE, address TEXT, phone VARCHAR(20)) ENGINE=InnoDB');
    $pdo->exec('CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, description TEXT, image VARCHAR(255), price DECIMAL(12,2) NOT NULL, quantity INT NOT NULL, category_id INT) ENGINE=InnoDB');
    $pdo->exec("CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, order_number VARCHAR(50) NOT NULL UNIQUE, total_price DECIMAL(12,2) NOT NULL, user_id INT NOT NULL, date_time DATETIME DEFAULT CURRENT_TIMESTAMP, status ENUM('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending', FOREIGN KEY (user_id) REFERENCES users(id)) ENGINE=InnoDB");
    $pdo->exec('CREATE TABLE order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL, price DECIMAL(12,2) NOT NULL, FOREIGN KEY (order_id) REFERENCES orders(id), FOREIGN KEY (product_id) REFERENCES products(id)) ENGINE=InnoDB');
    $pdo->exec(file_get_contents(__DIR__ . '/../transaction-migration.sql'));
    $pdo->exec(file_get_contents(__DIR__ . '/../order-contact-migration.sql'));
    $pdo->exec(file_get_contents(__DIR__ . '/../order-admin-migration.sql'));
    $pdo->exec("INSERT INTO products (name, price, quantity) VALUES ('Test product', 12500.50, 3), ('Second product', 100.00, 2)");
    $environment = getenv();
    $environment['DB_NAME'] = $db;
    $server = proc_open(['php', '-S', '127.0.0.1:' . $port, '-t', dirname(__DIR__, 2)], [0 => ['pipe', 'r'], 1 => ['file', '/dev/null', 'a'], 2 => ['file', '/dev/null', 'a']], $pipes, dirname(__DIR__, 2), $environment);
    if (!is_resource($server)) {
        throw new RuntimeException('Cannot start PHP server');
    }
    for ($i = 0; $i < 30; $i++) {
        $socket = @fsockopen('127.0.0.1', $port);
        if ($socket) {
            fclose($socket);
            break;
        }
        usleep(100000);
    }
    [$status, $body] = request('index.php', $cookie1);
    check($status === 200 && str_contains($body, 'catalog.js?v=' . hash_file('sha256', __DIR__ . '/../catalog.js')), 'Catalog script URL matches its current content');
    [$status, $body] = request('product.php?id=1', $cookie1);
    check($status === 200, 'Product page loads');
    $token = getToken($body);
    [$status, $body] = request('product.php', $cookie1, ['token' => $token, 'id' => 1, 'action' => 'buy']);
    check($status === 303 && str_contains($body, 'Location: auth.php'), 'Direct purchase requires authentication');
    [, $body] = request('auth.php?mode=register', $cookie1);
    [$status, $body] = request('auth.php', $cookie1, ['token' => getToken($body), 'mode' => 'register', 'name' => 'Customer', 'email' => 'customer@example.test', 'password' => 'password123']);
    check($status === 303 && str_contains($body, 'Location: checkout.php?source=direct'), 'Registration resumes direct checkout');
    [, $body] = request('checkout.php?source=direct', $cookie1);
    check(str_contains($body, '12.500,50'), 'Checkout uses product price');
    $token = getToken($body);
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'direct']);
    check($status === 200 && str_contains($body, 'Nomor telepon wajib') && (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() === 0, 'Checkout rejects missing contact details');
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'direct', 'phone' => 'invalid', 'address' => 'Alamat']);
    check($status === 200 && str_contains($body, 'Nomor telepon wajib'), 'Checkout rejects invalid phone');
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'direct', 'phone' => '08123456789', 'address' => str_repeat('a', 1001)]);
    check($status === 200 && str_contains($body, 'Alamat wajib') && str_contains($body, 'value="08123456789"'), 'Checkout rejects long address and preserves input');
    $contact = ['phone' => '+62 812-3456', 'address' => "Jalan <Melati>\nNo. 2"];
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'direct'] + $contact);
    check($status === 303 && preg_match('~Location: invoice.php\?id=(\d+)~', $body, $matches) === 1, 'Checkout creates invoice');
    $invoice = $matches[1];
    check($pdo->query('SELECT phone, address FROM orders')->fetch() === $contact, 'Order stores contact details');
    [$status, $body] = request('invoice.php?id=' . $invoice, $cookie1);
    check($status === 200 && str_contains($body, '+62 812-3456') && str_contains($body, 'Jalan &lt;Melati&gt;'), 'Invoice displays escaped contact details');
    check((int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 2, 'Checkout decreases stock');
    check($pdo->query('SELECT total_price FROM orders')->fetchColumn() === '12500.50', 'Order total persisted exactly');
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'direct']);
    check($status === 200 && (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() === 1, 'Repeated checkout does not duplicate order');
    [, $body] = request('product.php?id=1', $cookie1);
    [$status, $body] = request('product.php', $cookie1, ['token' => getToken($body), 'id' => 1, 'action' => 'cart']);
    check($status === 303 && str_contains($body, 'Location: cart.php'), 'Authenticated customer adds item to cart');
    [, $body] = request('cart.php', $cookie1);
    $token = getToken($body);
    request('cart.php', $cookie1, ['token' => $token, 'id' => 1, 'action' => 'update', 'quantity' => 3]);
    [, $body] = request('checkout.php?source=cart', $cookie1);
    check(str_contains($body, 'stok tidak cukup'), 'Insufficient stock is shown');
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'cart'] + $contact);
    check(str_contains($body, 'tidak mencukupi') && (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn() === 1, 'Insufficient stock rejects order');
    request('cart.php', $cookie1, ['token' => $token, 'id' => 1, 'action' => 'update', 'quantity' => 2]);
    [$status, $body] = request('checkout.php', $cookie1, ['token' => $token, 'source' => 'cart', 'phone' => '021123456', 'address' => 'Alamat baru']);
    check($status === 303 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 0, 'Cart checkout saves order and stock');
    check($pdo->query('SELECT phone, address FROM orders WHERE id = ' . (int) $invoice)->fetch() === $contact, 'Later checkout preserves earlier contact details');
    [, $body] = request('auth.php?mode=register', $cookie2);
    request('auth.php', $cookie2, ['token' => getToken($body), 'mode' => 'register', 'name' => 'Other', 'email' => 'other@example.test', 'password' => 'password123']);
    [$status] = request('invoice.php?id=' . $invoice, $cookie2);
    check($status === 404, 'Invoice is private to owner');
    [, $body] = request('product.php?id=2', $cookie3);
    [$status, $body] = request('product.php', $cookie3, ['token' => getToken($body), 'id' => 2, 'action' => 'cart']);
    check($status === 303 && str_contains($body, 'Location: auth.php'), 'Guest cart action requires authentication');
    [, $body] = request('auth.php', $cookie3);
    [$status, $body] = request('auth.php', $cookie3, ['token' => getToken($body), 'mode' => 'login', 'email' => 'other@example.test', 'password' => 'password123']);
    check($status === 303 && str_contains($body, 'Location: cart.php'), 'Login resumes cart');
    [, $body] = request('cart.php', $cookie3);
    check(str_contains($body, 'Second product'), 'Cart survives login');
    $cartToken = getToken($body);
    request('cart.php', $cookie3, ['token' => $cartToken, 'id' => 2, 'action' => 'remove']);
    [, $body] = request('cart.php', $cookie3);
    check(str_contains($body, 'Keranjang masih kosong'), 'Cart item can be removed');
    [$status] = request('cart.php', $cookie1, ['token' => 'invalid', 'id' => 1, 'action' => 'remove']);
    check($status === 403, 'Invalid CSRF token rejected');
    [, $body] = request('cart.php', $cookie1);
    [$status] = request('logout.php', $cookie1, ['token' => getToken($body)]);
    check($status === 303, 'Logout ends session');
    [, $body] = request('auth.php', $cookie1);
    [$status, $body] = request('auth.php', $cookie1, ['token' => getToken($body), 'mode' => 'login', 'email' => 'customer@example.test', 'password' => 'password123']);
    check($status === 303, 'Existing customer can log in');
    $pdo->exec("INSERT INTO orders (order_number, total_price, user_id) VALUES ('OLD-ORDER', 0, 1)");
    [$status, $body] = request('invoice.php?id=' . $pdo->lastInsertId(), $cookie1);
    check($status === 200 && !str_contains($body, 'Nomor telepon:'), 'Existing orders without contact details remain viewable');

    [, $buyerOrders] = request('orders.php', $cookie1);
    check(str_contains($buyerOrders, 'Pesanan Saya') && str_contains($buyerOrders, 'OLD-ORDER'), 'Customer can list own orders');
    [, $otherOrders] = request('orders.php', $cookie2);
    check(!str_contains($otherOrders, 'OLD-ORDER'), 'Customer cannot list another customer’s orders');
    $buyerToken = getToken($buyerOrders);
    $otherToken = getToken($otherOrders);
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $invoice, 'action' => 'delete', 'expected_status' => 'pending']);
    check($status === 403, 'Customer cannot delete orders');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $invoice, 'action' => 'advance', 'expected_status' => 'pending']);
    check($status === 403, 'Customer cannot advance order status');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $invoice, 'action' => 'cancel', 'expected_status' => 'pending']);
    check($status === 404, 'Customer cannot cancel another customer’s order');
    [$status] = request('orders.php', $cookie1, ['token' => 'invalid', 'id' => $invoice, 'action' => 'cancel', 'expected_status' => 'pending']);
    check($status === 403, 'Order actions require a valid CSRF token');
    [$status] = request('orders.php', $cookie1, ['token' => $buyerToken, 'id' => $invoice, 'action' => 'cancel', 'expected_status' => 'pending']);
    check($status === 303 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 1, 'Cancelling pending order restores stock');
    [$status] = request('orders.php', $cookie1, ['token' => $buyerToken, 'id' => $invoice, 'action' => 'cancel', 'expected_status' => 'pending']);
    check($status === 409 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 1, 'Repeated cancellation cannot restore stock twice');

    $pdo->exec('UPDATE users SET is_admin = 1 WHERE id = 2');
    [, $adminOrders] = request('orders.php', $cookie2);
    check(str_contains($adminOrders, 'Kelola Pesanan') && str_contains($adminOrders, 'OLD-ORDER'), 'Admin can list all orders');
    [$status] = request('invoice.php?id=' . $invoice, $cookie2);
    check($status === 200, 'Admin can view another customer’s invoice');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $invoice, 'action' => 'delete', 'expected_status' => 'cancelled']);
    check($status === 303 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 1, 'Deleting cancelled order does not restore stock again');
    $secondOrder = (int) $pdo->query("SELECT id FROM orders WHERE status = 'pending' AND order_number != 'OLD-ORDER'")->fetchColumn();
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $secondOrder, 'action' => 'advance', 'expected_status' => 'pending']);
    check($status === 303 && $pdo->query("SELECT status FROM orders WHERE id = $secondOrder")->fetchColumn() === 'paid', 'Admin advances pending to paid');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $secondOrder, 'action' => 'advance', 'expected_status' => 'pending']);
    check($status === 409 && $pdo->query("SELECT status FROM orders WHERE id = $secondOrder")->fetchColumn() === 'paid', 'Repeated action cannot skip a status');
    [$status] = request('orders.php', $cookie1, ['token' => $buyerToken, 'id' => $secondOrder, 'action' => 'cancel', 'expected_status' => 'paid']);
    check($status === 409, 'Paid order cannot be cancelled by customer');
    request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $secondOrder, 'action' => 'advance', 'expected_status' => 'paid']);
    request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $secondOrder, 'action' => 'advance', 'expected_status' => 'shipped']);
    check($pdo->query("SELECT status FROM orders WHERE id = $secondOrder")->fetchColumn() === 'delivered', 'Admin advances status sequentially to delivered');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $secondOrder, 'action' => 'delete', 'expected_status' => 'delivered']);
    check($status === 303 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 3, 'Deleting delivered order restores stock');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $secondOrder, 'action' => 'delete', 'expected_status' => 'delivered']);
    check($status === 404 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 3, 'Repeated deletion does not restore stock twice');

    $pdo->exec("INSERT INTO orders (order_number, total_price, user_id) VALUES ('OVERFLOW-TEST', 0, 1)");
    $overflowOrder = (int) $pdo->lastInsertId();
    $pdo->exec("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($overflowOrder, 1, 1, 1), ($overflowOrder, 2, 1, 1)");
    $pdo->exec('UPDATE products SET quantity = 2147483647 WHERE id = 2');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $overflowOrder, 'action' => 'delete', 'expected_status' => 'pending']);
    check($status === 409 && (int) $pdo->query('SELECT quantity FROM products WHERE id=1')->fetchColumn() === 3 && (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE id=$overflowOrder")->fetchColumn() === 1, 'Stock overflow rolls back all restoration and deletion');
    $pdo->exec("INSERT INTO orders (order_number, total_price, user_id, status) VALUES ('NULL-STATUS', 0, 1, NULL)");
    $nullStatusOrder = (int) $pdo->lastInsertId();
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $nullStatusOrder, 'action' => 'delete', 'expected_status' => '']);
    check($status === 303 && (int) $pdo->query("SELECT COUNT(*) FROM orders WHERE id=$nullStatusOrder")->fetchColumn() === 0, 'Admin can delete a legacy order with no status');
    $pdo->exec('UPDATE users SET is_admin = 0 WHERE id = 2');
    [$status] = request('orders.php', $cookie2, ['token' => $otherToken, 'id' => $overflowOrder, 'action' => 'delete', 'expected_status' => 'pending']);
    check($status === 403, 'Revoked admin rights take effect immediately');
} finally {
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    if ($created) {
        $pdo->exec("DROP DATABASE `$db`");
    }
    unlink($cookie1);
    unlink($cookie2);
    unlink($cookie3);
}

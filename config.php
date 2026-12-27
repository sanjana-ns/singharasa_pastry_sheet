<?php
declare(strict_types=1);
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'singharasa_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Change this if your MySQL root account has a password.
define('BASE_URL', '/singharasa_pastry_sheet');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config.php and import database/singharasa_db.sql.');
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . BASE_URL . $path);
    exit;
}
function require_login(): void {
    if (empty($_SESSION['user'])) redirect('/login.php');
}
function require_owner(): void {
    require_login();
    if ($_SESSION['user']['role'] !== 'owner') {
        http_response_code(403);
        exit('Access denied.');
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(419);
            exit('Invalid form token. Please go back and try again.');
        }
    }
}


/**
 * Complete an order and deduct raw materials exactly once.
 * Recipe quantities are configured by the owner per one product pack.
 * All changes are performed in one transaction to prevent partial deductions.
 */
function complete_order_and_deduct_stock(PDO $pdo, int $orderId): void {
    $pdo->beginTransaction();
    try {
        $orderStmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? FOR UPDATE");
        $orderStmt->execute([$orderId]);
        $order = $orderStmt->fetch();

        if (!$order) {
            throw new RuntimeException('Order not found.');
        }
        if ($order['status'] === 'Completed' && !empty($order['stock_deducted_at'])) {
            $pdo->commit();
            return; // Idempotent: never deduct twice.
        }
        if ($order['status'] === 'Cancelled') {
            throw new RuntimeException('A cancelled order cannot be completed.');
        }

        $itemsStmt = $pdo->prepare(
            "SELECT oi.product_id, oi.quantity, p.name
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = ?"
        );
        $itemsStmt->execute([$orderId]);
        $orderItems = $itemsStmt->fetchAll();
        if (!$orderItems) {
            throw new RuntimeException('This order has no order items.');
        }

        // Combine ingredient requirements across all products in this order.
        $required = [];
        $recipeStmt = $pdo->prepare(
            "SELECT ri.inventory_id, ri.quantity_per_pack, i.item_name, i.unit
             FROM recipe_items ri
             JOIN inventory i ON i.id = ri.inventory_id
             WHERE ri.product_id = ? AND ri.quantity_per_pack > 0"
        );
        foreach ($orderItems as $item) {
            $recipeStmt->execute([(int)$item['product_id']]);
            $recipe = $recipeStmt->fetchAll();
            if (!$recipe) {
                throw new RuntimeException(
                    'Recipe is not configured for ' . $item['name'] .
                    '. Ask the owner to set ingredient quantities per pack in Stock Management.'
                );
            }
            foreach ($recipe as $ingredient) {
                $inventoryId = (int)$ingredient['inventory_id'];
                if (!isset($required[$inventoryId])) {
                    $required[$inventoryId] = [
                        'name' => $ingredient['item_name'],
                        'unit' => $ingredient['unit'],
                        'quantity' => 0.0
                    ];
                }
                $required[$inventoryId]['quantity'] +=
                    (float)$ingredient['quantity_per_pack'] * (int)$item['quantity'];
            }
        }

        if (!$required) {
            throw new RuntimeException('No recipe ingredients have been configured.');
        }

        // Lock inventory rows and validate all stock before changing any quantity.
        $lockInventory = $pdo->prepare("SELECT quantity FROM inventory WHERE id = ? FOR UPDATE");
        $updateInventory = $pdo->prepare("UPDATE inventory SET quantity = quantity - ? WHERE id = ?");
        $insertTransaction = $pdo->prepare(
            "INSERT INTO stock_transactions
             (inventory_id, order_id, transaction_type, quantity_change, note)
             VALUES (?, ?, 'Production Use', ?, ?)"
        );

        $shortages = [];
        foreach ($required as $inventoryId => &$need) {
            $lockInventory->execute([$inventoryId]);
            $current = $lockInventory->fetchColumn();
            if ($current === false || (float)$current + 0.000001 < $need['quantity']) {
                $shortages[] = $need['name'] . ' (need ' .
                    number_format($need['quantity'], 3) . ' ' . $need['unit'] .
                    ', available ' . number_format((float)$current, 3) . ' ' . $need['unit'] . ')';
            }
        }
        unset($need);

        if ($shortages) {
            throw new RuntimeException('Not enough raw material stock: ' . implode('; ', $shortages));
        }

        foreach ($required as $inventoryId => $need) {
            $updateInventory->execute([$need['quantity'], $inventoryId]);
            $insertTransaction->execute([
                $inventoryId,
                $orderId,
                -$need['quantity'],
                'Raw materials used to complete order #' . $orderId
            ]);
        }

        $done = $pdo->prepare(
            "UPDATE orders SET status = 'Completed', stock_deducted_at = CURRENT_TIMESTAMP WHERE id = ?"
        );
        $done->execute([$orderId]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

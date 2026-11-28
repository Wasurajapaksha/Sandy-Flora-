<?php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Order එක මේ user ටම අයිතිද බලනවා
$stmt = $pdo->prepare("SELECT * FROM Orders WHERE order_id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order){
    die("Order not found");
}

// get Order items 
$stmt = $pdo->prepare("
    SELECT oi.quantity, oi.price as order_price,
           f.flower_name, f.price, f.image 
    FROM order_item oi 
    JOIN Flower f ON oi.flower_id = f.flower_id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h1>Order #<?= str_pad($order['order_id'], 5, '0', STR_PAD_LEFT) ?></h1>
    <p><strong>Date:</strong> <?= date('M d, Y', strtotime($order['order_date'])) ?></p>
    <p><strong>Status:</strong> <?= $order['status'] ?></p>
    <p><strong>Total:</strong> Rs. <?= number_format($order['total_amount'], 2) ?></p>
    
    <table style="width: 100%; margin-top: 2rem; border-collapse: collapse;">
        <tr style="border-bottom: 2px solid #eee;">
            <th style="padding: 1rem; text-align: left;">Product</th>
            <th style="padding: 1rem;">Qty</th>
            <th style="padding: 1rem;">Price</th>
            <th style="padding: 1rem;">Total</th>
        </tr>
        <?php foreach($order_items as $item): ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 1rem;">
                <img src="uploads/<?= $item['image'] ?>" width="50" style="margin-right: 1rem; vertical-align: middle;">
                <?= htmlspecialchars($item['flower_name']) ?>
            </td>
            <td style="padding: 1rem; text-align: center;"><?= $item['quantity'] ?></td>
            <td style="padding: 1rem;">Rs. <?= number_format($item['price'], 2) ?></td>
            <td style="padding: 1rem;">Rs. <?= number_format($item['quantity'] * $item['price'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <a href="dashboard.php?tab=orders" style="display: inline-block; margin-top: 2rem;">← Back</a>
</section>

<?php require_once 'includes/footer.php'; ?>
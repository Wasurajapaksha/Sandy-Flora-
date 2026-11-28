<?php
// admin/orders.php
require_once 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    
    $pdo->prepare("UPDATE Orders SET status = ? WHERE order_id = ?")->execute([$status, $order_id]);
    $message = "Order #$order_id status updated to $status.";
}

// Fetch all orders
$stmt = $pdo->query("
    SELECT o.*, u.name, u.email 
    FROM Orders o 
    JOIN User u ON o.user_id = u.user_id 
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll();
?>

<div class="card">
    <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Manage Orders</h3>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (count($orders) > 0): ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?= str_pad($order['order_id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <strong style="display: block;"><?= htmlspecialchars($order['name']) ?></strong>
                                <span style="font-size: 0.85rem; color: #64748b;"><?= htmlspecialchars($order['email']) ?><br><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($order['phone']) ?></span>
                            </td>
                            <td><?= date('M d, Y H:i', strtotime($order['order_date'])) ?></td>
                            <td style="font-weight: 600;">Rs. <?= number_format($order['total_amount'], 2) ?></td>
                            <td>
                                <span style="font-size: 0.8rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 20px; 
                                    <?php if($order['status'] == 'Pending') echo 'background: #fef3c7; color: #d97706;'; 
                                    elseif($order['status'] == 'Confirmed') echo 'background: #dbeafe; color: #2563eb;'; 
                                    elseif($order['status'] == 'Delivered') echo 'background: #dcfce7; color: #16a34a;'; 
                                    else echo 'background: #fee2e2; color: #dc2626;'; ?>">
                                    <?= $order['status'] ?>
                                </span>
                            </td>
                            <td>
                                <form action="orders.php" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                    <select name="status" style="padding: 0.4rem; border: 1px solid #ccc; border-radius: 4px; font-size: 0.9rem;">
                                        <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Confirmed" <?= $order['status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="Cancelled" <?= $order['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary" style="padding: 0.4rem 0.8rem;">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="color: #64748b;">No orders found.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

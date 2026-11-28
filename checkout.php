<?php
// checkout.php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT ci.cart_item_id, ci.quantity, f.flower_id, f.flower_name, f.price, f.quantity as stock 
    FROM Cart c 
    JOIN Cart_item ci ON c.cart_id = ci.cart_id 
    JOIN Flower f ON ci.flower_id = f.flower_id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (count($cart_items) === 0 && empty($_POST)) {
    header("Location: cart.php");
    exit;
}

$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);

    if (empty($address) || empty($phone)) {
        $error = "Please provide both shipping address and phone number.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Create Order
            $order_stmt = $pdo->prepare("INSERT INTO Orders (user_id, total_amount, shipping_address, phone, status) VALUES (?, ?, ?, ?, 'Pending')");
            $order_stmt->execute([$user_id, $total_amount, $address, $phone]);
            $order_id = $pdo->lastInsertId();

            // 2. Insert Order Items & Update Stock
            $item_stmt = $pdo->prepare("INSERT INTO Order_item (order_id, flower_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            $stock_stmt = $pdo->prepare("UPDATE Flower SET quantity = quantity - ? WHERE flower_id = ?");
            
            foreach ($cart_items as $item) {
                if ($item['stock'] < $item['quantity']) {
                    throw new Exception("Not enough stock for " . $item['flower_name']);
                }
                
                $item_stmt->execute([$order_id, $item['flower_id'], $item['quantity'], $item['price']]);
                $stock_stmt->execute([$item['quantity'], $item['flower_id']]);
            }

            // 3. Clear Cart
            $cart_id_stmt = $pdo->prepare("SELECT cart_id FROM Cart WHERE user_id = ?");
            $cart_id_stmt->execute([$user_id]);
            $cart = $cart_id_stmt->fetch();
            
            if ($cart) {
                $pdo->prepare("DELETE FROM Cart_item WHERE cart_id = ?")->execute([$cart['cart_id']]);
            }

            $pdo->commit();
            
            $success = "Order placed successfully! Your Order ID is #" . str_pad($order_id, 5, '0', STR_PAD_LEFT);
            $cart_items = []; // Clear for display
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order: " . $e->getMessage();
        }
    }
}
?>

<section style="padding: 4rem 2rem; max-width: 1000px; margin: 0 auto; min-height: 70vh;">
    <h1 class="section-title">Checkout</h1>

    <?php if ($error): ?>
        <div class="alert" style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 2rem; text-align: center;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--color-white); border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; color: #16a34a; font-size: 2.5rem;">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 style="color: var(--color-dark); margin-bottom: 1rem;">Thank you for your order!</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;"><?= htmlspecialchars($success) ?></p>
            <p style="margin-bottom: 2rem; color: #666;">We will contact you shortly via phone to confirm your Cash on Delivery order.</p>
            <a href="dashboard.php?tab=orders" class="nav-btn" style="display: inline-block;">View My Orders</a>
        </div>
    <?php elseif (count($cart_items) > 0): ?>
        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 3rem;">
            
            <!-- Checkout Form -->
            <div style="background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
                <h2 style="color: var(--color-rose-gold); margin-bottom: 2rem; font-size: 1.5rem;">Shipping Details</h2>
                
                <form action="checkout.php" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Payment Method</label>
                        <div style="padding: 1rem; border: 1px solid var(--color-light-pink); border-radius: 8px; background: #fff0f2; color: var(--color-dark); font-weight: 500;">
                            <i class="fa-solid fa-money-bill-wave" style="color: var(--color-rose-gold); margin-right: 10px;"></i> Cash on Delivery (COD) Only
                        </div>
                    </div>

                    <div>
                        <label for="address" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Delivery Address *</label>
                        <textarea id="address" name="address" rows="3" required placeholder="Enter full address..." style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit; resize: vertical;"></textarea>
                    </div>

                    <div>
                        <label for="phone" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Contact Phone *</label>
                        <input type="text" id="phone" name="phone" required placeholder="07XXXXXXXX" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                    </div>

                    <button type="submit" class="nav-btn" style="border: none; cursor: pointer; padding: 1rem; font-size: 1.2rem; margin-top: 1rem; width: 100%;">Place Order (Rs. <?= number_format($total_amount, 2) ?>)</button>
                </form>
            </div>

            <!-- Order Summary -->
            <div style="background: var(--color-bg-light); padding: 2rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); align-self: start;">
                <h3 style="color: var(--color-dark); margin-bottom: 1.5rem; border-bottom: 2px solid #ddd; padding-bottom: 0.5rem;">Order Summary</h3>
                
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; max-height: 300px; overflow-y: auto;">
                    <?php foreach($cart_items as $item): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
                            <div style="display: flex; flex-direction: column;">
                                <span style="font-weight: 500; color: var(--color-dark);"><?= htmlspecialchars($item['flower_name']) ?></span>
                                <span style="font-size: 0.9rem; color: #666;">Qty: <?= $item['quantity'] ?> × Rs. <?= number_format($item['price'], 2) ?></span>
                            </div>
                            <span style="font-weight: 600;">Rs. <?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="display: flex; justify-content: space-between; font-size: 1.3rem; font-weight: 700; color: var(--color-dark); border-top: 2px solid #ddd; padding-top: 1rem;">
                    <span>Total To Pay</span>
                    <span style="color: var(--color-rose-gold);">Rs. <?= number_format($total_amount, 2) ?></span>
                </div>
            </div>

        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>

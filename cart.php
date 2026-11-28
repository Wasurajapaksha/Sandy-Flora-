<?php
// cart.php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_qty') {
        $cart_item_id = (int)$_POST['cart_item_id'];
        $qty = (int)$_POST['quantity'];
        
        if ($qty > 0) {
            // Verify stock before update
            $stmt = $pdo->prepare("SELECT f.quantity FROM Cart_item ci JOIN Flower f ON ci.flower_id = f.flower_id WHERE ci.cart_item_id = ?");
            $stmt->execute([$cart_item_id]);
            $flower = $stmt->fetch();
            
            if ($flower && $qty <= $flower['quantity']) {
                $pdo->prepare("UPDATE Cart_item SET quantity = ? WHERE cart_item_id = ?")->execute([$qty, $cart_item_id]);
            } else {
                $message = "Cannot update quantity. Not enough stock available.";
            }
        }
    } elseif ($action === 'remove_item') {
        $cart_item_id = (int)$_POST['cart_item_id'];
        $pdo->prepare("DELETE FROM Cart_item WHERE cart_item_id = ?")->execute([$cart_item_id]);
    }
}

// Fetch cart items
$stmt = $pdo->prepare("
    SELECT ci.cart_item_id, ci.quantity, f.flower_id, f.flower_name, f.price, f.image, f.quantity as stock 
    FROM Cart c 
    JOIN Cart_item ci ON c.cart_id = ci.cart_id 
    JOIN Flower f ON ci.flower_id = f.flower_id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$subtotal = 0;
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto; min-height: 70vh;">
    <h1 class="section-title">Shopping Cart</h1>

    <?php if ($message): ?>
        <div class="alert" style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: var(--border-radius); margin-bottom: 2rem; text-align: center;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (count($cart_items) > 0): ?>
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 3rem; margin-top: 2rem;">
            
            <!-- Cart Items -->
            <div>
                <div style="background: var(--color-white); border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); overflow: hidden;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--color-bg-light); text-align: left; border-bottom: 2px solid var(--color-light-pink);">
                                <th style="padding: 1.5rem 1rem;">Product</th>
                                <th style="padding: 1.5rem 1rem;">Price</th>
                                <th style="padding: 1.5rem 1rem;">Quantity</th>
                                <th style="padding: 1.5rem 1rem;">Total</th>
                                <th style="padding: 1.5rem 1rem;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($cart_items as $item): 
                                $item_total = $item['price'] * $item['quantity'];
                                $subtotal += $item_total;
                            ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 1.5rem 1rem; display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 80px; height: 80px; border-radius: 8px; overflow: hidden; background: #e2e8f0; flex-shrink: 0;">
                                            <img src="images/products/<?= htmlspecialchars($item['image']) ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                        </div>
                                        <a href="product.php?id=<?= $item['flower_id'] ?>" style="font-weight: 600; color: var(--color-dark); transition: var(--transition);" onmouseover="this.style.color='var(--color-rose-gold)'" onmouseout="this.style.color='var(--color-dark)'">
                                            <?= htmlspecialchars($item['flower_name']) ?>
                                        </a>
                                    </td>
                                    <td style="padding: 1.5rem 1rem;">Rs. <?= number_format($item['price'], 2) ?></td>
                                    <td style="padding: 1.5rem 1rem;">
                                        <form action="cart.php" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                                            <input type="hidden" name="action" value="update_qty">
                                            <input type="hidden" name="cart_item_id" value="<?= $item['cart_item_id'] ?>">
                                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" style="width: 60px; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; text-align: center;">
                                            <button type="submit" style="background: none; border: none; cursor: pointer; color: var(--color-rose-gold);" title="Update Quantity"><i class="fa-solid fa-arrows-rotate"></i></button>
                                        </form>
                                    </td>
                                    <td style="padding: 1.5rem 1rem; font-weight: 600;">Rs. <?= number_format($item_total, 2) ?></td>
                                    <td style="padding: 1.5rem 1rem; text-align: center;">
                                        <form action="cart.php" method="POST">
                                            <input type="hidden" name="action" value="remove_item">
                                            <input type="hidden" name="cart_item_id" value="<?= $item['cart_item_id'] ?>">
                                            <button type="submit" style="background: none; border: none; cursor: pointer; color: #dc2626; font-size: 1.2rem;" title="Remove Item"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cart Summary -->
            <div style="background: var(--color-white); padding: 2rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); align-self: start; position: sticky; top: 100px;">
                <h3 style="color: var(--color-dark); margin-bottom: 1.5rem; font-size: 1.5rem; border-bottom: 2px solid var(--color-light-pink); padding-bottom: 0.5rem;">Order Summary</h3>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.1rem; color: #666;">
                    <span>Subtotal</span>
                    <span>Rs. <?= number_format($subtotal, 2) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.1rem; color: #666;">
                    <span>Delivery</span>
                    <span style="color: #10b981;">Free (Local)</span>
                </div>
                
                <hr style="border: none; border-top: 1px dashed #ccc; margin: 1.5rem 0;">
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; font-size: 1.4rem; font-weight: 700; color: var(--color-dark);">
                    <span>Total</span>
                    <span style="color: var(--color-rose-gold);">Rs. <?= number_format($subtotal, 2) ?></span>
                </div>

                <a href="checkout.php" class="nav-btn" style="display: block; text-align: center; width: 100%; font-size: 1.2rem; padding: 1rem;">Proceed to Checkout</a>
                
                <div style="margin-top: 1rem; text-align: center; color: #666; font-size: 0.9rem;">
                    <i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery available
                </div>
            </div>

        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 5rem 2rem; background: var(--color-white); border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            <div style="width: 120px; height: 120px; background: var(--color-bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                <i class="fa-solid fa-basket-shopping" style="font-size: 4rem; color: var(--color-light-pink);"></i>
            </div>
            <h2 style="color: var(--color-dark); margin-bottom: 1rem;">Your cart is empty</h2>
            <p style="color: #666; margin-bottom: 2rem; font-size: 1.1rem;">Looks like you haven't added any flowers to your cart yet.</p>
            <a href="products.php" class="nav-btn" style="display: inline-block; font-size: 1.1rem; padding: 0.8rem 2rem;">Continue Shopping</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>

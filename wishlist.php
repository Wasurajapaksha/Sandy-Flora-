<?php
// wishlist.php
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'remove_item') {
        $wishlist_item_id = (int)$_POST['wishlist_item_id'];
        $pdo->prepare("DELETE FROM Wishlist_item WHERE wishlist_item_id = ?")->execute([$wishlist_item_id]);
        $message = "Item removed from wishlist.";
        $msg_type = "success";
    } elseif ($action === 'move_to_cart') {
        $flower_id = (int)$_POST['flower_id'];
        $wishlist_item_id = (int)$_POST['wishlist_item_id'];
        
        // Ensure stock is > 0 before moving
        $st = $pdo->prepare("SELECT quantity FROM Flower WHERE flower_id = ?");
        $st->execute([$flower_id]);
        $flw = $st->fetch();

        if ($flw && $flw['quantity'] > 0) {
            // Get/Create Cart
            $cart_stmt = $pdo->prepare("SELECT cart_id FROM Cart WHERE user_id = ?");
            $cart_stmt->execute([$user_id]);
            $cart = $cart_stmt->fetch();
            if (!$cart) {
                $pdo->prepare("INSERT INTO Cart (user_id) VALUES (?)")->execute([$user_id]);
                $cart_id = $pdo->lastInsertId();
            } else {
                $cart_id = $cart['cart_id'];
            }

            // Insert to cart or update qty
            $item_stmt = $pdo->prepare("SELECT cart_item_id, quantity FROM Cart_item WHERE cart_id = ? AND flower_id = ?");
            $item_stmt->execute([$cart_id, $flower_id]);
            $item = $item_stmt->fetch();
            
            if ($item) {
                if (($item['quantity'] + 1) <= $flw['quantity']) {
                    $pdo->prepare("UPDATE Cart_item SET quantity = quantity + 1 WHERE cart_item_id = ?")->execute([$item['cart_item_id']]);
                }
            } else {
                $pdo->prepare("INSERT INTO Cart_item (cart_id, flower_id, quantity) VALUES (?, ?, 1)")->execute([$cart_id, $flower_id]);
            }
            
            // Remove from wishlist
            $pdo->prepare("DELETE FROM Wishlist_item WHERE wishlist_item_id = ?")->execute([$wishlist_item_id]);
            
            $message = "Moved to cart successfully!";
            $msg_type = "success";
        } else {
            $message = "Cannot move to cart. Item is out of stock.";
            $msg_type = "error";
        }
    }
}

// Fetch wishlist items
$stmt = $pdo->prepare("
    SELECT wi.wishlist_item_id, f.flower_id, f.flower_name, f.price, f.image, f.quantity as stock 
    FROM Wishlist w 
    JOIN Wishlist_item wi ON w.wishlist_id = wi.wishlist_id 
    JOIN Flower f ON wi.flower_id = f.flower_id 
    WHERE w.user_id = ?
");
$stmt->execute([$user_id]);
$wishlist_items = $stmt->fetchAll();
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto; min-height: 70vh;">
    <h1 class="section-title">My Wishlist</h1>

    <?php if ($message): ?>
        <div class="alert" style="padding: 1rem; border-radius: var(--border-radius); margin-bottom: 2rem; text-align: center;
             background: <?= $msg_type === 'error' ? '#fee2e2' : '#dcfce7' ?>;
             color: <?= $msg_type === 'error' ? '#b91c1c' : '#15803d' ?>;">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php if($msg_type === 'success' && $action === 'move_to_cart'): ?>
            <script>setTimeout(() => window.location.href = window.location.href, 1500);</script>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (count($wishlist_items) > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <?php foreach($wishlist_items as $item): ?>
                <div style="background: var(--color-white); border-radius: var(--border-radius); overflow: hidden; box-shadow: 0 4px 15px var(--color-shadow); transition: var(--transition); display: flex; flex-direction: column;">
                    <div style="height: 250px; background: #e2e8f0; position: relative;">
                        <img src="images/products/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['flower_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                        
                        <form action="wishlist.php" method="POST" style="position: absolute; top: 10px; right: 10px;">
                            <input type="hidden" name="action" value="remove_item">
                            <input type="hidden" name="wishlist_item_id" value="<?= $item['wishlist_item_id'] ?>">
                            <button type="submit" style="background: white; border: none; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #dc2626; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); transition: transform 0.2s;" title="Remove from Wishlist" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                    
                    <div style="padding: 1.5rem; display: flex; flex-direction: column; flex: 1;">
                        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <a href="product.php?id=<?= $item['flower_id'] ?>"><?= htmlspecialchars($item['flower_name']) ?></a>
                        </h3>
                        <p style="color: var(--color-rose-gold); font-weight: 700; font-size: 1.2rem; margin-bottom: auto;">Rs. <?= number_format($item['price'], 2) ?></p>
                        
                        <div style="margin-top: 1.5rem;">
                            <?php if($item['stock'] > 0): ?>
                                <form action="wishlist.php" method="POST">
                                    <input type="hidden" name="action" value="move_to_cart">
                                    <input type="hidden" name="flower_id" value="<?= $item['flower_id'] ?>">
                                    <input type="hidden" name="wishlist_item_id" value="<?= $item['wishlist_item_id'] ?>">
                                    <button type="submit" class="nav-btn" style="width: 100%; border: none; cursor: pointer; font-size: 1rem;"><i class="fa-solid fa-basket-shopping"></i> Move to Cart</button>
                                </form>
                            <?php else: ?>
                                <button disabled class="nav-btn" style="background: #ccc; cursor: not-allowed; width: 100%; border: none; font-size: 1rem;">Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 5rem 2rem; background: var(--color-white); border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            <i class="fa-regular fa-heart" style="font-size: 4rem; color: var(--color-light-pink); margin-bottom: 1rem;"></i>
            <h2 style="color: var(--color-dark); margin-bottom: 1rem;">Your wishlist is empty</h2>
            <p style="color: #666; margin-bottom: 2rem;">Save your favorite flowers here to buy them later.</p>
            <a href="products.php" class="nav-btn" style="display: inline-block;">Discover Flowers</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>

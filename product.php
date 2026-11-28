<?php
// product.php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: products.php");
    exit;
}

// Fetch flower details
$stmt = $pdo->prepare("SELECT f.*, c.category_name FROM Flower f LEFT JOIN Category c ON f.category_id = c.category_id WHERE f.flower_id = ?");
$stmt->execute([$id]);
$flower = $stmt->fetch();

if (!$flower) {
    header("Location: products.php");
    exit;
}

$message = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $action = $_POST['action'] ?? '';
    $user_id = $_SESSION['user_id'];
    $flower_id = $flower['flower_id'];

    if ($action === 'add_to_cart' && $flower['quantity'] > 0) {
        $qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($qty > 0 && $qty <= $flower['quantity']) {
            // Check if cart exists for user
            $cart_stmt = $pdo->prepare("SELECT cart_id FROM Cart WHERE user_id = ?");
            $cart_stmt->execute([$user_id]);
            $cart = $cart_stmt->fetch();

            if (!$cart) {
                $pdo->prepare("INSERT INTO Cart (user_id) VALUES (?)")->execute([$user_id]);
                $cart_id = $pdo->lastInsertId();
            } else {
                $cart_id = $cart['cart_id'];
            }

            // Check if item already in cart
            $item_stmt = $pdo->prepare("SELECT cart_item_id, quantity FROM Cart_item WHERE cart_item_id = ? AND flower_id = ?");
            $item_stmt->execute([$cart_id, $flower_id]);
            $item = $item_stmt->fetch();

            if ($item) {
                $new_qty = $item['quantity'] + $qty;
                if ($new_qty <= $flower['quantity']) {
                    $pdo->prepare("UPDATE Cart_item SET quantity = ? WHERE cart_item_id = ?")->execute([$new_qty, $item['cart_item_id']]);
                    $message = "Cart updated successfully!";
                    $msg_type = "success";
                } else {
                    $message = "Cannot add more than available stock.";
                    $msg_type = "error";
                }
            } else {
                $pdo->prepare("INSERT INTO Cart_item (cart_id, flower_id, quantity) VALUES (?, ?, ?)")->execute([$cart_id, $flower_id, $qty]);
                $message = "Added to cart successfully!";
                $msg_type = "success";
            }
        }
    } elseif ($action === 'add_to_wishlist') {
        $wl_stmt = $pdo->prepare("SELECT wishlist_id FROM Wishlist WHERE user_id = ?");
        $wl_stmt->execute([$user_id]);
        $wl = $wl_stmt->fetch();

        if (!$wl) {
            $pdo->prepare("INSERT INTO Wishlist (user_id) VALUES (?)")->execute([$user_id]);
            $wl_id = $pdo->lastInsertId();
        } else {
            $wl_id = $wl['wishlist_id'];
        }

        try {
            $pdo->prepare("INSERT INTO Wishlist_item (wishlist_id, flower_id) VALUES (?, ?)")->execute([$wl_id, $flower_id]);
            $message = "Added to wishlist!";
            $msg_type = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { 
                $message = "Item is already in your wishlist.";
                $msg_type = "info";
            } else {
                $message = "Failed to add to wishlist.";
                $msg_type = "error";
            }
        }
    }
}
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto;">
    <?php if ($message): ?>
        <div class="alert" style="padding: 1rem; border-radius: var(--border-radius); margin-bottom: 2rem; text-align: center; transition: opacity 0.3s; 
             background: <?= $msg_type === 'error' ? '#fee2e2' : ($msg_type === 'info' ? '#e0f2fe' : '#dcfce7') ?>;
             color: <?= $msg_type === 'error' ? '#b91c1c' : ($msg_type === 'info' ? '#0369a1' : '#15803d') ?>;">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php if($msg_type === 'success' && $action === 'add_to_cart'): ?>
            <script>
                setTimeout(() => window.location.href = window.location.href, 1500);
            </script>
        <?php endif; ?>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 4rem; background: var(--color-white); padding: 3rem; border-radius: var(--border-radius); box-shadow: 0 4px 20px var(--color-shadow);">
        
        <div style="border-radius: var(--border-radius); overflow: hidden; background: #e2e8f0; position: relative; min-height: 400px;">
            <div style="position: absolute; top:0; left:0; width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#94a3b8;"><i class="fa-solid fa-image fa-5x"></i></div>
            <img src="images/products/<?= htmlspecialchars($flower['image']) ?>" alt="<?= htmlspecialchars($flower['flower_name']) ?>" style="width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 1;" onerror="this.style.display='none'">
        </div>

        <div>
            <div style="margin-bottom: 1rem; color: var(--color-rose-gold); font-weight: 500; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">
                <?= htmlspecialchars($flower['category_name']) ?>
            </div>
            <h1 style="font-size: 2.5rem; color: var(--color-dark); margin-bottom: 1rem; line-height: 1.2;"><?= htmlspecialchars($flower['flower_name']) ?></h1>
            <div style="font-size: 2rem; color: var(--color-rose-gold); font-weight: 700; margin-bottom: 1.5rem;">
                Rs. <?= number_format($flower['price'], 2) ?>
            </div>
            
            <p style="color: var(--color-text); line-height: 1.8; margin-bottom: 2rem; font-size: 1.1rem;">
                <?= nl2br(htmlspecialchars($flower['description'])) ?>
            </p>

            <div style="margin-bottom: 2rem; padding: 1rem; background: <?= $flower['quantity'] > 0 ? '#f0fdf4' : '#fef2f2' ?>; border-radius: 8px; display: inline-block;">
                <span style="font-weight: 600; color: <?= $flower['quantity'] > 0 ? '#166534' : '#991b1b' ?>;">
                    <i class="fa-solid <?= $flower['quantity'] > 0 ? 'fa-check-circle' : 'fa-xmark-circle' ?>"></i> 
                    <?= $flower['quantity'] > 0 ? $flower['quantity'] . ' in stock' : 'Out of Stock' ?>
                </span>
            </div>

            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($flower['quantity'] > 0): ?>
                    <form action="" method="POST" style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <input type="hidden" name="action" value="add_to_cart">
                        <input type="number" name="quantity" value="1" min="1" max="<?= $flower['quantity'] ?>" style="width: 80px; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit; text-align: center; font-size: 1.1rem; outline: none;">
                        <button type="submit" class="nav-btn" style="border: none; cursor: pointer; flex: 1; font-size: 1.1rem;"><i class="fa-solid fa-basket-shopping"></i> Add to Cart</button>
                    </form>
                <?php else: ?>
                    <button disabled class="nav-btn" style="background: #ccc; cursor: not-allowed; width: 100%; border: none; font-size: 1.1rem; margin-bottom: 1rem;">Out of Stock</button>
                <?php endif; ?>

                <form action="" method="POST">
                    <input type="hidden" name="action" value="add_to_wishlist">
                    <button type="submit" style="background: none; border: 1px solid var(--color-rose-gold); color: var(--color-rose-gold); padding: 0.8rem; border-radius: var(--border-radius); cursor: pointer; width: 100%; font-family: inherit; font-size: 1.1rem; transition: var(--transition); font-weight: 500;" onmouseover="this.style.background='var(--color-rose-gold)'; this.style.color='white';" onmouseout="this.style.background='none'; this.style.color='var(--color-rose-gold)';">
                        <i class="fa-regular fa-heart"></i> Add to Wishlist
                    </button>
                </form>

            <?php else: ?>
                <div style="background: var(--color-bg-light); padding: 1.5rem; border-radius: var(--border-radius); border: 1px solid #e2e8f0;">
                    <p style="margin-bottom: 1rem;"><i class="fa-solid fa-circle-info" style="color: var(--color-rose-gold);"></i> Please log in to purchase or save items.</p>
                    <div style="display: flex; gap: 1rem;">
                        <a href="login.php" class="nav-btn" style="text-align: center; flex: 1;">Login</a>
                        <a href="register.php" style="flex: 1; text-align: center; padding: 0.6rem; border: 1px solid var(--color-rose-gold); color: var(--color-rose-gold); border-radius: 30px; font-weight: 500;">Sign Up</a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

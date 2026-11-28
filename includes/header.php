<?php
// includes/header.php
require_once 'db.php';
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) AS count FROM cart c JOIN cart_item ci ON c.cart_id = ci.cart_item_id WHERE c.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $res = $stmt->fetch();
    $cart_count = $res['count'] ? $res['count'] : 0;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sandy Flora - Welimada Boralanda</title>
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fa-solid fa-leaf"></i> Sandy Flora
            </a>
            <button class="nav-toggle" id="nav-toggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <ul class="nav-menu" id="nav-menu">
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="about.php" class="nav-link">About Us</a></li>
                <li><a href="products.php" class="nav-link">Shop</a></li>
                <li><a href="contact.php" class="nav-link">Contact</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php" class="nav-link"><i class="fa-regular fa-user"></i> Dashboard</a></li>
                    <li><a href="wishlist.php" class="nav-link"><i class="fa-regular fa-heart"></i></a></li>
                    <li>
                        <a href="cart.php" class="nav-link nav-cart">
                            <i class="fa-solid fa-basket-shopping"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="cart-badge"><?= htmlspecialchars($cart_count) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li><a href="logout.php" class="nav-link nav-btn">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-link">Login</a></li>
                    <li><a href="register.php" class="nav-link nav-btn">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="main-content">
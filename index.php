<?php
// index.php
require_once 'includes/header.php';

// Fetch top categories
$cat_stmt = $pdo->query("SELECT * FROM Category LIMIT 3");
$categories = $cat_stmt->fetchAll();

// Fetch featured flowers
$flower_stmt = $pdo->query("SELECT * FROM Flower ORDER BY created_at DESC LIMIT 6");
$featured_flowers = $flower_stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="hero">
    <div class
    style="background: linear-gradient(rgba(243, 213, 234, 0.7), rgba(182, 159, 176, 0.7)), url('images/products/wallpaper.jpg') center/cover; padding: 6rem 2rem; text-align: center;">
    <h1 style="font-size: 3.5rem; color: var(--color-rose-gold); margin-bottom: 1rem;">Welcome to Sandy Flora</h1>
    <p style="font-size: 1.2rem; color: var(--color-dark); margin-bottom: 2rem; max-width: 600px; margin-inline: auto;">
        Discover the freshest and most beautiful floral arrangements in Welimada Boralanda.</p>
    <a href="products.php" class="nav-btn" style="display: inline-block; font-size: 1.1rem; padding: 0.8rem 2rem;">Shop
        Now</a>
</section>

<!-- Categories Section -->
<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h2 class="section-title">Shop by Category</h2>
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <?php foreach ($categories as $cat): ?>
            <div
                style="background: var(--color-white); border-radius: var(--border-radius); padding: 2rem; text-align: center; box-shadow: 0 4px 15px var(--color-shadow); transition: var(--transition);">
                <i class="fa-solid fa-seedling"
                    style="font-size: 3rem; color: var(--color-light-pink); margin-bottom: 1rem;"></i>
                <h3 style="color: var(--color-rose-gold);">
                    <?= htmlspecialchars($cat['category_name']) ?>
                </h3>
                <p style="margin-bottom: 1.5rem;">
                    <?= htmlspecialchars($cat['description']) ?>
                </p>
                <a href="products.php?category=<?= $cat['category_id'] ?>"
                    style="color: var(--color-rose-gold); font-weight: 600;">View Collection <i
                        class="fa-solid fa-arrow-right"></i></a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Products Section -->
<section style="background: var(--color-white); padding: 4rem 2rem;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 class="section-title">Featured Flowers</h2>
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <?php foreach ($featured_flowers as $flower): ?>
                <div
                    style="background: var(--color-bg-light); border-radius: var(--border-radius); overflow: hidden; box-shadow: 0 4px 15px var(--color-shadow); transition: var(--transition); border: 1px solid rgba(183, 110, 121, 0.1);">
                    <div style="height: 250px; background: #e2e8f0; position: relative;">
                        <!-- Placeholder for image if local image doesn't exist -->
                        <div
                            style="position: absolute; top:0; left:0; width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#94a3b8;">
                            <i class="fa-solid fa-image fa-3x"></i></div>
                        <img src="images/products/<?= htmlspecialchars($flower['image']) ?>"
                            alt="<?= htmlspecialchars($flower['flower_name']) ?>"
                            style="width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 1;"
                            onerror="this.style.display='none'">
                    </div>
                    <div style="padding: 1.5rem;">
                        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-dark);">
                            <?= htmlspecialchars($flower['flower_name']) ?>
                        </h3>
                        <p style="color: var(--color-rose-gold); font-weight: 700; font-size: 1.2rem; margin-bottom: 1rem;">
                            Rs.
                            <?= number_format($flower['price'], 2) ?>
                        </p>
                        <a href="product.php?id=<?= $flower['flower_id'] ?>" class="nav-btn"
                            style="display: block; text-align: center; width: 100%;">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
<?php
// products.php
require_once 'includes/header.php';

// Fetch all categories for filter
$cat_stmt = $pdo->query("SELECT * FROM Category");
$categories = $cat_stmt->fetchAll();

// Filtering and Searching
$where_clauses = [];
$params = [];

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search) {
    $where_clauses[] = "(flower_name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
if ($category_id > 0) {
    $where_clauses[] = "category_id = ?";
    $params[] = $category_id;
}

$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = "WHERE " . implode(' AND ', $where_clauses);
}

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$order_by = "ORDER BY created_at DESC"; // Default
if ($sort === 'price_asc') {
    $order_by = "ORDER BY price ASC";
} elseif ($sort === 'price_desc') {
    $order_by = "ORDER BY price DESC";
}

$query = "SELECT * FROM Flower $where_sql $order_by";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$flowers = $stmt->fetchAll();
?>

<section style="padding: 4rem 2rem; max-width: 1200px; margin: 0 auto;">
    <h1 class="section-title">Shop Our Flowers</h1>

    <!-- Filter and Search Bar -->
    <div style="background: var(--color-white); padding: 1.5rem; border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow); margin-bottom: 2rem;">
        <form action="products.php" method="GET" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between;">
            <div style="flex: 1; min-width: 250px; display: flex; gap: 0.5rem;">
                <input type="text" name="search" placeholder="Search flowers..." value="<?= htmlspecialchars($search) ?>" style="flex: 1; padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit;">
                <button type="submit" class="nav-btn" style="border: none; cursor: pointer; padding: 0.8rem 1.2rem;"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <select name="category" onchange="this.form.submit()" style="padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit; outline: none;">
                    <option value="0">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>" <?= $category_id == $cat['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="sort" onchange="this.form.submit()" style="padding: 0.8rem; border: 1px solid #ccc; border-radius: var(--border-radius); font-family: inherit; outline: none;">
                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                    <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    <?php if (count($flowers) > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 2rem;">
            <?php foreach($flowers as $flower): ?>
                <div style="background: var(--color-white); border-radius: var(--border-radius); overflow: hidden; box-shadow: 0 4px 15px var(--color-shadow); transition: var(--transition); border: 1px solid transparent;">
                    <div style="height: 250px; background: #e2e8f0; position: relative;">
                        <!-- Image placeholder -->
                        <div style="position: absolute; top:0; left:0; width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#94a3b8;"><i class="fa-solid fa-image fa-3x"></i></div>
                        <img src="images/products/<?= htmlspecialchars($flower['image']) ?>" alt="<?= htmlspecialchars($flower['flower_name']) ?>" style="width: 100%; height: 100%; object-fit: cover; position: relative; z-index: 1;" onerror="this.style.display='none'">
                        
                        <?php if($flower['quantity'] <= 0): ?>
                            <div style="position: absolute; top: 10px; right: 10px; background: rgba(220, 38, 38, 0.9); color: white; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; z-index: 2;">Out of Stock</div>
                        <?php endif; ?>
                    </div>
                    <div style="padding: 1.5rem;">
                        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem; color: var(--color-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars($flower['flower_name']) ?></h3>
                        <p style="color: var(--color-rose-gold); font-weight: 700; font-size: 1.2rem; margin-bottom: 1rem;">Rs. <?= number_format($flower['price'], 2) ?></p>
                        <a href="product.php?id=<?= $flower['flower_id'] ?>" class="nav-btn" style="display: block; text-align: center; width: 100%;">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 4rem; background: var(--color-white); border-radius: var(--border-radius); box-shadow: 0 4px 15px var(--color-shadow);">
            <i class="fa-solid fa-seedling" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
            <h2 style="color: var(--color-dark);">No flowers found</h2>
            <p>Try adjusting your search or filter criteria to find what you're looking for.</p>
            <a href="products.php" class="nav-btn" style="display: inline-block; margin-top: 1rem;">Clear Filters</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>

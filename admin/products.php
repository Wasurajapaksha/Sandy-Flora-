<?php
// admin/products.php
require_once 'includes/header.php';

$message = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = filter_input(INPUT_POST, 'flower_name', FILTER_SANITIZE_STRING);
        $desc = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $price = filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $qty = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
        $cat_id = filter_input(INPUT_POST, 'category_id', FILTER_SANITIZE_NUMBER_INT);
        
        // Simple file upload logic placeholder (assuming 'default.jpg' for this task unless handling files fully)
        // In a real app, you would handle $_FILES['image']
        $image = 'default.jpg'; 

        if ($name && $price > 0) {
            $stmt = $pdo->prepare("INSERT INTO Flower (flower_name, description, price, quantity, category_id, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $desc, $price, $qty, $cat_id ?: null, $image]);
            $message = "Product added successfully.";
            $msg_type = "success";
        } else {
            $message = "Please provide valid product details.";
            $msg_type = "error";
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['flower_id'];
        $pdo->prepare("DELETE FROM Flower WHERE flower_id = ?")->execute([$id]);
        $message = "Product deleted.";
        $msg_type = "success";
    } elseif ($action === 'update_stock') {
        $id = (int)$_POST['flower_id'];
        $qty = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT);
        $pdo->prepare("UPDATE Flower SET quantity = ? WHERE flower_id = ?")->execute([$qty, $id]);
        $message = "Stock updated successfully.";
        $msg_type = "success";
    }
}

// Fetch categories for dropdown
$cat_stmt = $pdo->query("SELECT * FROM Category ORDER BY category_name ASC");
$categories = $cat_stmt->fetchAll();

// Fetch products
$stmt = $pdo->query("SELECT f.*, c.category_name FROM Flower f LEFT JOIN Category c ON f.category_id = c.category_id ORDER BY f.created_at DESC");
$products = $stmt->fetchAll();
?>

<?php if ($message): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Add New Product</h3>
    <form action="products.php" method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <input type="hidden" name="action" value="add">
        
        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Product Name *</label>
            <input type="text" name="flower_name" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Price (Rs) *</label>
            <input type="number" step="0.01" name="price" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Stock Quantity *</label>
            <input type="number" name="quantity" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Category</label>
            <select name="category_id" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">No Category</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
            <textarea name="description" rows="3" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px; resize: vertical;"></textarea>
        </div>
        
        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">product image</label>
            <input type="file" name="image" accept="images/*" style="width:100%; padding: 0.8rem; border: 1px solid #d1d5db; border-radius: 4px;">
        </div>
                
        <div style="grid-column: 1 / -1;">
            <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem;">Save Product</button>
        </div>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Manage Products</h3>
    
    <?php if (count($products) > 0): ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $product): ?>
                        <tr>
                            <td><?= $product['flower_id'] ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <img src="../images/products/<?= htmlspecialchars($product['image']) ?>" 
                                            width="40" height="40" 
                                            style="object-fit:cover; border-radius:4px;" 
                                            onerror="this.src='../images/products/default.jpg'">
                                        <span style="font-weight: 500;"><?= htmlspecialchars($product['flower_name']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>
                            <td style="font-weight: 600;">Rs. <?= number_format($product['price'], 2) ?></td>
                            <td>
                                <form action="products.php" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                    <input type="hidden" name="action" value="update_stock">
                                    <input type="hidden" name="flower_id" value="<?= $product['flower_id'] ?>">
                                    <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="0" style="width: 60px; padding: 0.4rem; border: 1px solid #ccc; border-radius: 4px;">
                                    <button type="submit" class="btn btn-primary" style="padding: 0.4rem; font-size: 0.8rem;" title="Update Stock"><i class="fa-solid fa-arrows-rotate"></i></button>
                                </form>
                                <?php if($product['quantity'] <= 0): ?>
                                    <span style="color: #dc2626; font-weight: bold; font-size: 0.8rem; display: block; margin-top: 4px;">Out of Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="products.php" method="POST" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="flower_id" value="<?= $product['flower_id'] ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem;"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p style="color: #64748b;">No products found.</p>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

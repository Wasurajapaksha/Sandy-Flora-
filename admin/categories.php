<?php
// admin/categories.php
require_once 'includes/header.php';

$message = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = filter_input(INPUT_POST, 'category_name', FILTER_SANITIZE_STRING);
        $desc = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);

        if ($name) {
            $stmt = $pdo->prepare("INSERT INTO Category (category_name, description) VALUES (?, ?)");
            $stmt->execute([$name, $desc]);
            $message = "Category added successfully.";
            $msg_type = "success";
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['category_id'];
        $pdo->prepare("DELETE FROM Category WHERE category_id = ?")->execute([$id]);
        $message = "Category deleted.";
        $msg_type = "success";
    }
}

// Fetch categories
$stmt = $pdo->query("SELECT * FROM Category ORDER BY category_name ASC");
$categories = $stmt->fetchAll();
?>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem;">
    
    <!-- Add Category Form -->
    <div class="card" style="align-self: start;">
        <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Add New Category</h3>
        
        <?php if ($message): ?>
            <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form action="categories.php" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
            <input type="hidden" name="action" value="add">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Category Name *</label>
                <input type="text" name="category_name" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                <textarea name="description" rows="4" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px; resize: vertical;"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Category</button>
        </form>
    </div>

    <!-- Category List -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: var(--color-dark);">Manage Categories</h3>
        
        <?php if (count($categories) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categories as $cat): ?>
                        <tr>
                            <td><?= $cat['category_id'] ?></td>
                            <td style="font-weight: 500;"><?= htmlspecialchars($cat['category_name']) ?></td>
                            <td style="color: #64748b; font-size: 0.9rem;"><?= htmlspecialchars($cat['description']) ?></td>
                            <td>
                                <form action="categories.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="category_id" value="<?= $cat['category_id'] ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem;"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #64748b;">No categories found. Create your first category.</p>
        <?php endif; ?>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>

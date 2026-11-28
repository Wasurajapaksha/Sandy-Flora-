<?php
include '../includes/db.php';

$id = $_GET['id'] ?? 0;
$message = '';

// get Categories
$cat_stmt = $pdo->query("SELECT * FROM category ORDER BY category_name ASC");
$categories = $cat_stmt->fetchAll();

// get flower's details 
$stmt = $pdo->prepare("SELECT * FROM flower WHERE flower_id = ?");
$stmt->execute([$id]);
$flower = $stmt->fetch();

if (!$flower) {
    header("Location: flowers.php");
    exit();
}

// Form submit කරාම update කරනවා
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flower_name = $_POST['flower_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];
    $image_name = $flower['image']; // පරණ image එක

    // if new image upload,
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/flowers/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    try {
        $sql = "UPDATE flower SET flower_name=?, description=?, price=?, quantity=?, category_id=?, image=? WHERE flower_id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$flower_name, $description, $price, $quantity, $category_id, $image_name, $id]);
        
        header("Location: flowers.php?updated=1");
        exit();
    } catch (\PDOException $e) {
        $message = "Database Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Flower - Sandy Flora Admin</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: #FDF6F7; }
        .sidebar { width: 250px; background: linear-gradient(180deg, #6a1b9a, #8e24aa); min-height: 100vh; color: white; padding: 20px; box-sizing: border-box; }
        .sidebar h2 { margin-bottom: 30px; font-size: 1.5rem; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 12px 15px; font-size: 16px; border-radius: 8px; margin-bottom: 5px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }
        .main-content { flex: 1; padding: 30px; }
        .header { background: white; padding: 20px 30px; border-radius: 15px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .header h1 { color: #B76E79; margin: 0; font-size: 2rem; }
        .form-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 700px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .btn-submit { background: #B76E79; color: white; padding: 12px 30px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #a05d68; }
        .btn-back { background: #777; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; margin-left: 10px; }
        .error { color: #e74c3c; margin-bottom: 15px; padding: 10px; background: #fdd; border-radius: 5px; }
        .current-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Sandy Flora Admin</h2>
        <a href="index.php">Dashboard</a>
        <a href="orders.php">Orders</a>
        <a href="flowers.php" class="active">Flowers & Stock</a>
        <a href="users.php">Users</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="main-content">
        <div class="header">
            <h1>Edit Flower: <?= htmlspecialchars($flower['flower_name']) ?></h1>
        </div>
        <div class="form-container">
            <?php if (!empty($message)): ?>
                <p class="error"><?= $message ?></p>
            <?php endif; ?>
            <form action="edit_flower.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="flower_name">Flower Name</label>
                    <input type="text" id="flower_name" name="flower_name" value="<?= htmlspecialchars($flower['flower_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required><?= htmlspecialchars($flower['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="price">Price (Rs.)</label>
                    <input type="number" step="0.01" id="price" name="price" value="<?= $flower['price'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity in Stock</label>
                    <input type="number" id="quantity" name="quantity" value="<?= $flower['quantity'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= $cat['category_id'] == $flower['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Current Image</label>
                    <img src="../images/flowers/<?= htmlspecialchars($flower['image']) ?>" class="current-img">
                    <label for="image">Change Image (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <button type="submit" class="btn-submit">Update Flower</button>
                <a href="flowers.php" class="btn-back">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
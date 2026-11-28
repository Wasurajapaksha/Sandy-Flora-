<?php
include '../includes/db.php';

$message = '';

// gets category in DB for dropdown 
$cat_stmt = $pdo->query("SELECT * FROM category ORDER BY category_name ASC");
$categories = $cat_stmt->fetchAll();

// after submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flower_name = $_POST['flower_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $_POST['category_id'];
    
    // Image upload handling
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/flowers/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]); // same name අවුල් එන්නෙ නැති වෙන්න time එක දැම්මා
        $target_file = $target_dir . $image_name;
        
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $message = "Sorry, there was an error uploading your file.";
        }
    } else {
        $message = "Please select an image to upload.";
    }

    if (empty($message)) {
        try {
            $sql = "INSERT INTO flower (flower_name, description, price, quantity, category_id, image) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$flower_name, $description, $price, $quantity, $category_id, $image_name]);
            
            header("Location: flowers.php?success=1");
            exit();
        } catch (\PDOException $e) {
            $message = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Flower - Sandy Flora Admin</title>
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
            <h1>Add New Flower</h1>
            <p>Add a new flower variety to your inventory</p>
        </div>

        <div class="form-container">
            <?php if (!empty($message)): ?>
                <p class="error"><?= $message ?></p>
            <?php endif; ?>

            <form action="add_flower.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="flower_name">Flower Name</label>
                    <input type="text" id="flower_name" name="flower_name" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price (Rs.)</label>
                    <input type="number" step="0.01" id="price" name="price" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity in Stock</label>
                    <input type="number" id="quantity" name="quantity" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">-- Select a Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Flower Image</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>

                <button type="submit" class="btn-submit">Save Flower</button>
                <a href="flowers.php" class="btn-back">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
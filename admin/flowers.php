<?php
include '../includes/db.php'; // මේකෙන් $pdo variable එක එනවා
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flowers & Stock - Sandy Flora Admin</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: #FDF6F7; }
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #6a1b9a, #8e24aa);
            min-height: 100vh;
            color: white;
            padding: 20px;
            box-sizing: border-box;
        }
        .sidebar h2 { margin-bottom: 30px; font-size: 1.5rem; }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            font-size: 16px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: background 0.2s;
        }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); }
        .main-content {
            flex: 1;
            padding: 30px;
        }
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header h1 { color: #B76E79; margin: 0; font-size: 2rem; }
        .header p { color: #555; margin: 5px 0 0; }
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .btn-add {
            background: #B76E79;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            float: right;
            margin-bottom: 20px;
        }
        .btn-add:hover { background: #a05d68; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        th {
            background: #FDF6F7;
            color: #B76E79;
            font-weight: 600;
        }
        tr:hover { background: #FDF6F7; }
        .flower-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }
        .stock-low { color: #e74c3c; font-weight: 600; }
        .stock-ok { color: #27ae60; font-weight: 600; }
        .desc { 
            max-width: 300px; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
            color: #666;
            font-size: 14px;
        }
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 5px;
            display: inline-block;
        }
        .btn-edit { background: #3498db; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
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
            <h1>Flowers & Stock Management</h1>
            <p>Manage your flower inventory</p>
        </div>

        <div class="table-container">
            <a href="add_flower.php" class="btn-add">+ Add New Flower</a>
            <h3 style="color: #B76E79; margin-top: 0;">All Flowers</h3>
            
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>ID</th>
                        <th>Flower Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT * FROM flower ORDER BY flower_id DESC");
                        $flowers = $stmt->fetchAll();

                        if (count($flowers) > 0) {
                            foreach ($flowers as $row) {
                                $stock_class = $row['quantity'] < 2000 ? 'stock-low' : 'stock-ok';
                                echo "<tr>";
                                echo "<td><img src='../images/products/" . htmlspecialchars($row['image']) . "' class='flower-img' alt='" . htmlspecialchars($row['flower_name']) . "'></td>";
                                echo "<td>#" . $row['flower_id'] . "</td>";
                                echo "<td><strong>" . htmlspecialchars($row['flower_name']) . "</strong></td>";
                                echo "<td class='desc' title='" . htmlspecialchars($row['description']) . "'>" . htmlspecialchars($row['description']) . "</td>";
                                echo "<td>Rs. " . number_format($row['price'], 2) . "</td>";
                                echo "<td class='" . $stock_class . "'>" . $row['quantity'] . " pcs</td>";
                                echo "<td>
                                        <a href='edit_flower.php?id=" . $row['flower_id'] . "' class='btn-action btn-edit'>Edit</a>
                                        <a href='delete_flower.php?id=" . $row['flower_id'] . "' class='btn-action btn-delete' onclick='return confirm(\"Delete " . htmlspecialchars($row['flower_name']) . "?\")'>Delete</a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; padding: 30px;'>No flowers found. Add your first flower!</td></tr>";
                        }
                    } catch (\PDOException $e) {
                        echo "<tr><td colspan='7' style='text-align:center; color:red;'>Database Error: " . $e->getMessage() . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
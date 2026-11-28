<?php
session_start();
require_once '../includes/db.php';

// 1. Admin ද කියලා check කරනවා
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Stats ගන්නවා
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_sales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'Cancelled'")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM user WHERE role = 'user'")->fetchColumn();
$total_flowers = $pdo->query("SELECT COUNT(*) FROM flower")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Sandy Flora</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f89ed7; display: flex; }
        .sidebar { width: 250px; background: #640d43; min-height: 100vh; color: white; padding: 2rem 0; }
        .sidebar h2 { padding: 0 1.5rem; margin-bottom: 2rem; color: #e9e7ed; }
        .sidebar a { display: block; padding: 1rem 1.5rem; color: #d1d5db; text-decoration: none; }
        .sidebar a:hover { background: #540848; }
        .main { flex: 1; padding: 2rem; }
        .header { background: white; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
        .card { background: white; padding: 1.5rem; border-radius: 8px; }
        .card h3 { color: #aa2195; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .card p { font-size: 2rem; font-weight: bold; color: #850959; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Sandy Flora Admin</h2>
        <a href="index.php">Dashboard</a>
        <a href="orders.php">Orders</a>
        <a href="flowers.php">Flowers & Stock</a>
        <a href="users.php">Users</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="main">
        <div class="header">
            <h1>Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['name']) ?>!</p>
        </div>

        <div class="stats">
            <div class="card">
                <h3>Total Orders</h3>
                <p><?= $total_orders ?></p>
            </div>
            <div class="card">
                <h3>Total Sales</h3>
                <p>Rs. <?= number_format($total_sales ?? 0, 2) ?></p>
            </div>
            <div class="card">
                <h3>Customers</h3>
                <p><?= $total_users ?></p>
            </div>
            <div class="card">
                <h3>Flower Types</h3>
                <p><?= $total_flowers ?></p>
            </div>
        </div>
    </div>
</body>
</html>
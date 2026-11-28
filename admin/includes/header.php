<?php
// admin/includes/header.php
require_once '../includes/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$admin_name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sandy Flora</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-white: #ffffff;
            --color-dark: #1e293b;
            --color-light: #f8fafc;
            --color-primary: #B76E79; /* Rose Gold */
            --color-primary-light: #FFB6C1;
            --color-text: #334155;
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Outfit', sans-serif; background: var(--color-light); color: var(--color-text); display: flex; }
        
        /* Sidebar */
        .sidebar { width: var(--sidebar-width); background: var(--color-dark); color: white; min-height: 100vh; position: fixed; display: flex; flex-direction: column; }
        .sidebar-header { padding: 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { color: var(--color-primary-light); font-size: 1.5rem; }
        .nav-list { list-style: none; padding: 1rem 0; flex: 1; }
        .nav-item a { display: flex; align-items: center; padding: 1rem 1.5rem; color: #cbd5e1; text-decoration: none; transition: 0.3s; gap: 1rem; }
        .nav-item a:hover, .nav-item a.active { background: rgba(255,255,255,0.1); color: white; border-left: 4px solid var(--color-primary); }
        
        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 2rem; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 1rem 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 2rem; }
        
        /* Cards & Tables */
        .card { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8fafc; font-weight: 600; color: var(--color-dark); }
        
        /* Buttons */
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-family: inherit; font-size: 0.9rem; transition: 0.3s; }
        .btn-primary { background: var(--color-primary); color: white; }
        .btn-primary:hover { background: #a35d67; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        
        .alert { padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-success { background: #dcfce7; color: #16a34a; }
        .alert-error { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fa-solid fa-leaf"></i> Sandy Flora</h2>
        <p style="font-size: 0.8rem; color: #94a3b8; margin-top: 5px;">Admin Panel</p>
    </div>
    
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    <ul class="nav-list">
        <li class="nav-item"><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high" style="width: 20px;"></i> Dashboard</a></li>
        <li class="nav-item"><a href="orders.php" class="<?= $current_page == 'orders.php' ? 'active' : '' ?>"><i class="fa-solid fa-box-open" style="width: 20px;"></i> Orders</a></li>
        <li class="nav-item"><a href="products.php" class="<?= $current_page == 'products.php' ? 'active' : '' ?>"><i class="fa-solid fa-seedling" style="width: 20px;"></i> Products</a></li>
        <li class="nav-item"><a href="categories.php" class="<?= $current_page == 'categories.php' ? 'active' : '' ?>"><i class="fa-solid fa-tags" style="width: 20px;"></i> Categories</a></li>
        <li class="nav-item"><a href="users.php" class="<?= $current_page == 'users.php' ? 'active' : '' ?>"><i class="fa-solid fa-users" style="width: 20px;"></i> Users</a></li>
        <li class="nav-item"><a href="messages.php" class="<?= $current_page == 'messages.php' ? 'active' : '' ?>"><i class="fa-solid fa-envelope" style="width: 20px;"></i> Messages</a></li>
    </ul>
    
    <div style="padding: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
        <a href="../index.php" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-globe"></i> View Website</a>
    </div>
</aside>

<main class="main-content">
    <div class="top-bar">
        <h2 style="color: var(--color-dark); font-weight: 500;">Overview</h2>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="text-align: right;">
                <strong style="display: block; color: var(--color-dark);"><?= htmlspecialchars($admin_name) ?></strong>
                <span style="font-size: 0.8rem; color: #64748b;">Administrator</span>
            </div>
            <a href="../logout.php" class="btn btn-danger"><i class="fa-solid fa-power-off"></i> Logout</a>
        </div>
    </div>

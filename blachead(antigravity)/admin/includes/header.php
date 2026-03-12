<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | BLACKHEAD</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-sidebar {
            width: 280px;
            background: #111;
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 40px 0;
            box-shadow: 10px 0 30px rgba(0,0,0,0.05);
            z-index: 1001;
        }
        .admin-sidebar .logo {
            padding: 0 30px;
            margin-bottom: 50px;
            display: block;
            color: white;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-family: var(--font-heading);
        }
        .sidebar-links {
            padding: 0 15px;
        }
        .sidebar-links li {
            margin-bottom: 8px;
        }
        .sidebar-links li a {
            padding: 14px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #999;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-size: 14px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sidebar-links li a i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }
        .sidebar-links li a:hover {
            color: white;
            background: rgba(255,255,255,0.05);
            transform: translateX(5px);
        }
        .sidebar-links li a.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .admin-main {
            margin-left: 280px;
            padding: 40px 50px;
            background: #fafafa;
            min-height: 100vh;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xxl);
        }
        .stat-card {
            background: white;
            padding: var(--spacing-lg);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--light-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <a href="index.php" class="logo">BLACKHEAD ADMIN</a>
        <ul class="sidebar-links">
            <li><a href="index.php?page=dashboard" class="<?php echo $page == 'dashboard' ? 'active' : ''; ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
            <li><a href="index.php?page=categories" class="<?php echo $page == 'categories' ? 'active' : ''; ?>"><i class="fa-solid fa-list"></i> Categories</a></li>
            <li><a href="index.php?page=products" class="<?php echo $page == 'products' ? 'active' : ''; ?>"><i class="fa-solid fa-box"></i> Products</a></li>
            <li><a href="index.php?page=orders" class="<?php echo $page == 'orders' ? 'active' : ''; ?>"><i class="fa-solid fa-cart-shopping"></i> Orders</a></li>
            <li><a href="index.php?page=users" class="<?php echo $page == 'users' ? 'active' : ''; ?>"><i class="fa-solid fa-users"></i> Users</a></li>
            <li><a href="index.php?page=settings" class="<?php echo $page == 'settings' ? 'active' : ''; ?>"><i class="fa-solid fa-gear"></i> Settings</a></li>
            <li><a href="index.php?page=payment_settings" class="<?php echo $page == 'payment_settings' ? 'active' : ''; ?>"><i class="fa-solid fa-credit-card"></i> Payments</a></li>
            <li style="margin-top: 50px;"><a href="../index.php?action=logout"><i class="fa-solid fa-power-off"></i> Logout</a></li>
        </ul>
    </aside>
    <main class="admin-main">
    <main class="admin-main">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h1 style="margin: 0; font-size: 28px; font-weight: 900; color: #111;"><?php echo ucfirst($page); ?></h1>
                <p style="margin: 5px 0 0; color: #888; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Welcome back to the command center</p>
            </div>
            <div style="background: white; padding: 10px 20px; border-radius: 12px; border: 1px solid #eee; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                <div style="width: 35px; height: 35px; background: var(--primary-color); color: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 14px;">
                    <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-weight: 800; font-size: 12px; color: #111;"><?php echo $_SESSION['admin_name']; ?></div>
                    <div style="font-size: 10px; font-weight: 700; color: var(--light-text); text-transform: uppercase;">Administrator</div>
                </div>
            </div>
        </header>

        <?php if(isset($_SESSION['success'])): ?>
            <div style="background: #e6ffed; color: #008033; padding: 15px; margin-bottom: 20px; border-left: 5px solid #008033; font-size: 14px;">
                <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div style="background: #fff5f5; color: #cc0000; padding: 15px; margin-bottom: 20px; border-left: 5px solid #cc0000; font-size: 14px;">
                <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px;"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

<?php
// Fetch basic stats
$totalSales = $pdo->query("SELECT SUM(final_amount) FROM orders WHERE order_status != 'cancelled'")->fetchColumn() ?: 0;
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Recent Orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recentOrders = $stmt->fetchAll();
?>

<style>
    /* Dashboard Specific Styles */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--spacing-xl);
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    .stat-card-modern {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }
    .stat-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
    }
    .stat-card-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--card-accent, var(--primary-color));
    }
    .stat-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: var(--icon-bg, #f5f5f5);
        color: var(--icon-color, var(--primary-color));
    }
    .stat-content {
        flex: 1;
    }
    .stat-label {
        font-size: 13px;
        color: #888;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    .stat-value {
        font-size: 28px;
        font-weight: 900;
        color: #111;
        font-family: var(--font-heading);
    }
</style>

<div class="stats-grid">
    <div class="stat-card-modern" style="--card-accent: #3b82f6; --icon-bg: #eff6ff; --icon-color: #3b82f6;">
        <div class="stat-icon-wrapper"><i class="fa-solid fa-indian-rupee-sign"></i></div>
        <div class="stat-content">
            <div class="stat-label">Total Sales</div>
            <div class="stat-value"><?php echo formatPrice($totalSales); ?></div>
        </div>
    </div>
    <div class="stat-card-modern" style="--card-accent: #10b981; --icon-bg: #ecfdf5; --icon-color: #10b981;">
        <div class="stat-icon-wrapper"><i class="fa-solid fa-bag-shopping"></i></div>
        <div class="stat-content">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value"><?php echo $totalOrders; ?></div>
        </div>
    </div>
    <div class="stat-card-modern" style="--card-accent: #8b5cf6; --icon-bg: #f5f3ff; --icon-color: #8b5cf6;">
        <div class="stat-icon-wrapper"><i class="fa-solid fa-users"></i></div>
        <div class="stat-content">
            <div class="stat-label">Total Users</div>
            <div class="stat-value"><?php echo $totalUsers; ?></div>
        </div>
    </div>
    <div class="stat-card-modern" style="--card-accent: #f59e0b; --icon-bg: #fffbeb; --icon-color: #f59e0b;">
        <div class="stat-icon-wrapper"><i class="fa-solid fa-box-open"></i></div>
        <div class="stat-content">
            <div class="stat-label">Total Products</div>
            <div class="stat-value"><?php echo $totalProducts; ?></div>
        </div>
    </div>
</div>

<style>
    /* Recent Orders Table Styles */
    .dashboard-table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .dashboard-table-header {
        padding: 25px 30px;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
    }
    .dashboard-table-header h3 {
        margin: 0;
        font-weight: 900;
        text-transform: uppercase;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }
    .modern-table th {
        text-align: left;
        padding: 15px 30px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #888;
        font-weight: 700;
        border-bottom: 2px solid #eee;
    }
    .modern-table td {
        padding: 20px 30px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        vertical-align: middle;
    }
    .modern-table tbody tr {
        transition: background 0.2s;
    }
    .modern-table tbody tr:hover {
        background: #fafbfc;
    }
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-pending { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .badge-paid { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .badge-shipped { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .badge-delivered { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-cancelled { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
</style>

<div class="dashboard-table-card">
    <div class="dashboard-table-header">
        <h3><i class="fa-solid fa-clipboard-list" style="color: var(--primary-color);"></i> Recent Orders</h3>
        <a href="index.php?page=orders" class="btn btn-outline" style="padding: 10px 20px; font-size: 12px; font-weight: 800; border-radius: 6px;">VIEW ALL</a>
    </div>
    
    <div style="overflow-x: auto;">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentOrders as $order): ?>
                    <tr>
                        <td><a href="index.php?page=orders" style="font-weight: 900; color: #111;">#<?php echo $order['order_number']; ?></a></td>
                        <td>
                            <div style="font-weight: 600; color: #333;"><?php echo $order['user_name']; ?></div>
                        </td>
                        <td style="font-weight: 700;"><?php echo formatPrice($order['final_amount']); ?></td>
                        <td><span class="badge badge-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span></td>
                        <td style="color: #666; font-size: 13px;"><?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($recentOrders)): ?>
                    <tr><td colspan="5" style="text-align: center; padding: 40px; color: #888;">No recent orders.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

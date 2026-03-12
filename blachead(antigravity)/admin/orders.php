<div class="admin-card">
    <h3 style="font-weight: 900; text-transform: uppercase; margin-bottom: var(--spacing-xl); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">All Orders</h3>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Amt</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
            foreach($orders as $o): 
            ?>
            <tr class="cart-item">
                <td><strong>#<?php echo $o['order_number']; ?></strong></td>
                <td><?php echo $o['user_name']; ?></td>
                <td><?php echo formatPrice($o['final_amount']); ?></td>
                <td><span style="text-transform: uppercase; font-size: 10px;"><?php echo $o['payment_method']; ?></span></td>
                <td><span class="order-badge status-<?php echo $o['order_status']; ?>"><?php echo $o['order_status']; ?></span></td>
                <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
                <td>
                    <select onchange="updateOrderStatus(<?php echo $o['id']; ?>, this.value)" style="padding: 5px; font-size: 10px;">
                        <option value="pending" <?php echo $o['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $o['order_status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="shipped" <?php echo $o['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?php echo $o['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        <option value="cancelled" <?php echo $o['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function updateOrderStatus(orderId, status) {
    if(confirm('Update order status to ' + status + '?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'order_handler.php';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'order_id';
        idInput.value = orderId;
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        
        form.appendChild(idInput);
        form.appendChild(statusInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

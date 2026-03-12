<div class="admin-card">
    <h3 style="font-weight: 900; text-transform: uppercase; margin-bottom: var(--spacing-xl); border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">User Management</h3>

    <table class="cart-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
            foreach($users as $u): 
            ?>
            <tr class="cart-item">
                <td>#<?php echo $u['id']; ?></td>
                <td><strong><?php echo $u['name']; ?></strong></td>
                <td><?php echo $u['email']; ?></td>
                <td><span class="order-badge status-delivered">active</span></td>
                <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn btn-outline" style="font-size: 10px; padding: 5px 10px;">View Orders</button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

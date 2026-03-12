<style>
.admin-card {
    background: white;
    padding: var(--spacing-xl);
    border: 1px solid var(--border-color);
}
.cat-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-xxl);
}
</style>

<div class="admin-card">
    <h2 style="margin-bottom: var(--spacing-xl); border-bottom: 3px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">Manage Categories</h2>

    <!-- Add Category Form -->
    <form action="category_handler.php" method="POST" class="cat-form">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" required placeholder="e.g. Footwear">
        </div>
        <div class="form-group">
            <label>Parent Category (Optional)</label>
            <select name="parent_id" class="form-control">
                <option value="">None (Top Level)</option>
                <?php 
                $topCats = $pdo->query("SELECT * FROM categories WHERE parent_id IS NULL")->fetchAll();
                foreach($topCats as $tc) echo "<option value='{$tc['id']}'>{$tc['name']}</option>";
                ?>
            </select>
        </div>
        <div class="form-group" style="grid-column: 1 / -1;">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Brief description..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 200px;">Add Category</button>
    </form>

    <!-- Category List -->
    <table class="cart-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Parent</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $cats = $pdo->query("SELECT c1.*, c2.name as parent_name FROM categories c1 LEFT JOIN categories c2 ON c1.parent_id = c2.id ORDER BY c1.parent_id, c1.sort_order")->fetchAll();
            foreach($cats as $c): 
            ?>
            <tr class="cart-item">
                <td><strong><?php echo $c['name']; ?></strong></td>
                <td><?php echo $c['slug']; ?></td>
                <td><?php echo $c['parent_name'] ?: '-'; ?></td>
                <td><span class="order-badge status-<?php echo $c['status'] == 'active' ? 'delivered' : 'cancelled'; ?>"><?php echo $c['status']; ?></span></td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="#" style="color: var(--primary-color);"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="category_handler.php" method="POST" onsubmit="return confirm('Delete this category?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                            <button type="submit" style="background: none; border: none; color: var(--error-color); cursor: pointer;"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

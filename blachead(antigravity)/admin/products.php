<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-xl);">
        <h3 style="font-weight: 900; text-transform: uppercase; border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">Product Catalog</h3>
        <a href="index.php?page=add_product" class="btn btn-primary" style="font-size: 12px; padding: 10px 20px;">+ Add New Product</a>
    </div>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $prods = $pdo->query("SELECT p.*, c.name as cat_name, pi.image as product_image 
                                FROM products p 
                                LEFT JOIN categories c ON p.category_id = c.id 
                                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 
                                ORDER BY p.id DESC")->fetchAll();
            foreach($prods as $p): 
            ?>
            <tr class="cart-item">
                <td>
                    <img src="../assets/images/<?php echo $p['product_image'] ?: 'placeholder.jpg'; ?>" alt="" style="width: 50px; height: 50px; object-fit: contain; background: var(--light-bg);">
                </td>
                <td>
                    <div style="font-weight: 700;"><?php echo $p['name']; ?></div>
                    <div style="font-size: 10px; color: var(--light-text);">SKU: <?php echo $p['sku']; ?></div>
                </td>
                <td><?php echo $p['cat_name']; ?></td>
                <td><?php echo formatPrice($p['price']); ?></td>
                <td>25 in stock</td> <!-- Hardcoded for now, should use a sum of variants -->
                <td><span class="order-badge status-delivered">active</span></td>
                <td>
                    <div style="display: flex; gap: 10px;">
                        <a href="#" style="color: var(--primary-color);"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="product_handler.php" method="POST" onsubmit="return confirm('Delete this product?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            <button type="submit" style="background: none; border: none; color: var(--error-color); cursor: pointer;"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

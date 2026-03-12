<style>
.form-card {
    background: white;
    padding: var(--spacing-xxl);
    border: 1px solid var(--border-color);
}
.variant-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr 50px;
    gap: 15px;
    margin-bottom: 15px;
    align-items: flex-end;
}
.variant-row .form-group { margin-bottom: 0; }
</style>

<div class="form-card">
    <h2 style="margin-bottom: var(--spacing-xl); border-bottom: 3px solid var(--primary-color); padding-bottom: 10px; display: inline-block;">Add New Product</h2>
    
    <form action="product_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- Main Details -->
            <div>
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Classic Black Hoodie">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="8" placeholder="Enter detailed product description..."></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" name="price" class="form-control" required step="0.01">
                    </div>
                    <div class="form-group">
                        <label>Discount Price (₹)</label>
                        <input type="number" name="discount_price" class="form-control" step="0.01">
                    </div>
                </div>

                <!-- Variants Section -->
                <div style="margin-top: 30px;">
                    <h3 style="margin-bottom: 20px;">Inventory & Variants</h3>
                    <div id="variants-container">
                        <div class="variant-row">
                            <div class="form-group">
                                <label style="font-size: 10px;">Size</label>
                                <input type="text" name="variants[0][size]" class="form-control" placeholder="S, M, L">
                            </div>
                            <div class="form-group">
                                <label style="font-size: 10px;">Color</label>
                                <input type="text" name="variants[0][color]" class="form-control" placeholder="Black">
                            </div>
                            <div class="form-group">
                                <label style="font-size: 10px;">SKU</label>
                                <input type="text" name="variants[0][sku]" class="form-control">
                            </div>
                            <div class="form-group">
                                <label style="font-size: 10px;">Stock</label>
                                <input type="number" name="variants[0][stock]" class="form-control" value="0">
                            </div>
                            <button type="button" class="btn btn-outline" style="padding: 10px; color: var(--error-color); border-color: var(--border-color);"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline" style="font-size: 12px; margin-top: 10px;">+ Add Variant</button>
                </div>
            </div>

            <!-- Sidebar Details -->
            <div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php 
                        $cats = $pdo->query("SELECT * FROM categories")->fetchAll();
                        foreach($cats as $cat) echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Brand</label>
                    <input type="text" name="brand" class="form-control" value="BLACKHEAD">
                </div>
                <div class="form-group">
                    <label>SKU</label>
                    <input type="text" name="sku" class="form-control" placeholder="BH-PROD-XXX">
                </div>
                
                <div class="form-group" style="margin-top: 20px;">
                    <label>Product Images</label>
                    <input type="file" name="images[]" multiple class="form-control">
                    <p style="font-size: 10px; color: var(--light-text); margin-top: 5px;">Upload up to 5 high-quality images.</p>
                </div>

                <div style="margin-top: 30px; display: flex; flex-direction: column; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">PUBLISH PRODUCT</button>
                    <a href="index.php?page=products" class="btn btn-outline" style="width: 100%; text-align: center;">CANCEL</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.pdp-layout {
    display: grid;
    grid-template-columns: 1fr 450px;
    gap: var(--spacing-xxl);
    padding: var(--spacing-xxl) 0;
}

.product-gallery {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.main-image {
    background: var(--light-bg);
    aspect-ratio: 1/1;
    overflow: hidden;
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.product-details {
    position: sticky;
    top: 100px;
}

.pdp-brand {
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--light-text);
    margin-bottom: 5px;
}

.pdp-name {
    font-size: 2.5rem;
    font-weight: 900;
    text-transform: uppercase;
    line-height: 1.1;
    margin-bottom: var(--spacing-sm);
}

.pdp-price {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: var(--spacing-xl);
}

.pdp-section {
    margin-bottom: var(--spacing-xl);
}

.pdp-section-title {
    font-size: 14px;
    font-weight: 900;
    text-transform: uppercase;
    margin-bottom: var(--spacing-md);
}

.size-options {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.size-box {
    padding: 12px 20px;
    border: 1px solid var(--border-color);
    background: white;
    cursor: pointer;
    font-weight: 700;
    transition: var(--transition-fast);
}

.size-box:hover, .size-box.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

@media (max-width: 992px) {
    .pdp-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
$productId = $_GET['id'] ?? null;
if (!$productId) {
    echo "<script>window.location.href='index.php?page=products';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, pi.image as product_image FROM products p 
                     LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 
                     WHERE p.id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    echo "<script>window.location.href='index.php?page=404';</script>";
    exit;
}
?>

<div class="container">
    <div class="pdp-layout">
        <!-- Left: Image Gallery -->
        <div class="product-gallery">
            <div class="main-image">
                <img src="assets/images/<?php echo $product['product_image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
            </div>
            <!-- More images could go here -->
        </div>

        <!-- Right: Details & Purchase -->
        <div class="product-details">
            <div class="pdp-brand"><?php echo $product['brand']; ?></div>
            <h1 class="pdp-name"><?php echo $product['name']; ?></h1>
            <div class="pdp-price"><?php echo formatPrice($product['price']); ?></div>

            <?php
            // Fetch variants for this product
            $stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ? AND status = 'active' ORDER BY id ASC");
            $stmt->execute([$productId]);
            $variants = $stmt->fetchAll();
            $variants_json = json_encode($variants);
            ?>

            <div class="pdp-section">
                <div class="pdp-section-title">Select Size</div>
                <div class="size-options" id="size-selector">
                    <?php if(!empty($variants)): ?>
                        <?php foreach($variants as $index => $v): ?>
                            <div class="size-box <?php echo $index === 0 ? 'active' : ''; ?>" 
                                 data-size="<?php echo $v['size']; ?>" 
                                 data-stock="<?php echo $v['stock_quantity']; ?>"
                                 data-variant-id="<?php echo $v['id']; ?>">
                                <?php echo $v['size']; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: var(--light-text); font-size: 12px;">No sizes available for this product.</p>
                    <?php endif; ?>
                </div>
                <!-- Stock Alert Placeholder -->
                <div id="stock-alert" style="margin-top: 10px; font-weight: 700; font-size: 13px; color: #ff4757; min-height: 20px;"></div>
                <a href="index.php?page=size_guide" style="font-size: 12px; text-decoration: underline; margin-top: 10px; display: inline-block;">Size Guide</a>
            </div>

            <div style="display: flex; gap: var(--spacing-md); margin-bottom: var(--spacing-xl);">
                <form action="includes/cart_handler.php" method="POST" style="flex-grow: 1;">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="variant_id" id="selected-variant-id" value="<?php echo !empty($variants) ? $variants[0]['id'] : ''; ?>">
                    <input type="hidden" name="size" id="selected-size" value="<?php echo !empty($variants) ? $variants[0]['size'] : ''; ?>">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px; display: flex; justify-content: space-between; align-items: center;">
                        <span>ADD TO CART</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
                <form action="includes/wishlist_handler.php" method="POST">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="btn btn-outline" style="padding: 18px 24px;">
                        <i class="<?php echo isLoggedIn() && isInWishlist($pdo, $_SESSION['user_id'], $product['id']) ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                    </button>
                </form>
            </div>

            <div class="pdp-section">
                <div class="pdp-section-title">Product Description</div>
                <p style="color: var(--light-text); font-size: 14px; line-height: 1.6;">
                    <?php echo $product['description'] ?: "No description provided."; ?>
                </p>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: var(--spacing-md);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 14px;">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>Free delivery on orders over ₹999</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; font-size: 14px;">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>30-day free return policy</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products or Recommendations can go here -->
</div>

<script>
function updateStockAlert(box) {
    const stock = parseInt(box.getAttribute('data-stock'));
    const alertBox = document.getElementById('stock-alert');
    if (stock > 0 && stock <= 3) {
        alertBox.innerHTML = `<i class="fa-solid fa-fire"></i> HURRY! ONLY ${stock} ITEMS LEFT IN THIS SIZE`;
    } else if (stock === 0) {
        alertBox.innerHTML = `OUT OF STOCK`;
    } else {
        alertBox.innerHTML = '';
    }
}

// Initial check for selected size
document.addEventListener('DOMContentLoaded', () => {
    const activeBox = document.querySelector('.size-box.active');
    if (activeBox) updateStockAlert(activeBox);
});

document.querySelectorAll('.size-box').forEach(box => {
    box.addEventListener('click', function() {
        if (this.getAttribute('data-stock') == '0') return;
        
        document.querySelectorAll('.size-box').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        document.getElementById('selected-size').value = this.getAttribute('data-size');
        const variantId = this.getAttribute('data-variant-id');
        if (variantId) {
            const vInput = document.getElementById('selected-variant-id');
            if (vInput) vInput.value = variantId;
        }
        
        updateStockAlert(this);
    });
});
</script>

<style>
/* Home Page Specific Styles */
.hero {
    height: 80vh;
    background: url('assets/images/hero.jpg') center/cover no-repeat;
    display: flex;
    align-items: center;
    color: white;
}

.hero-content {
    background: rgba(0,0,0,0.4);
    padding: var(--spacing-xl);
    max-width: 600px;
}

.hero-content h1 {
    font-size: 3.5rem;
    font-weight: 900;
    text-transform: uppercase;
    line-height: 1;
    margin-bottom: var(--spacing-md);
}

.section-title {
    text-align: center;
    margin: var(--spacing-xxl) 0 var(--spacing-xl);
    text-transform: uppercase;
    font-weight: 900;
    letter-spacing: 2px;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--spacing-xl);
}

.product-card {
    position: relative;
    transition: var(--transition-normal);
}

.product-image {
    background: var(--light-bg);
    aspect-ratio: 1/1;
    overflow: hidden;
    position: relative;
}

.product-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition-normal);
}

.product-card:hover img {
    transform: scale(1.05);
}

.product-info {
    padding: var(--spacing-md) 0;
}

.product-name {
    font-weight: 700;
    margin-bottom: 4px;
}

.product-price {
    font-weight: 400;
}

.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: var(--primary-color);
    color: var(--secondary-color);
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    z-index: 10;
}

.categories-section {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--spacing-md);
    margin-top: var(--spacing-xxl);
}

.cat-item {
    height: 400px;
    position: relative;
    overflow: hidden;
    color: white;
}

.cat-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cat-overlay {
    position: absolute;
    bottom: 20px;
    left: 20px;
}

@media (max-width: 768px) {
    .categories-section {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Elevate Your Every Day</h1>
            <p class="mb-4">From premium essentials to statement pieces. Explore our latest collection for Men, Women, and Kids.</p>
            <a href="index.php?page=products" class="btn btn-primary" style="background: white; color: black;">Shop Collection</a>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="container">
    <div class="categories-section">
        <div class="cat-item">
            <img src="assets/images/cat-men.jpg" alt="Men">
            <div class="cat-overlay">
                <h2>MEN</h2>
                <a href="index.php?page=products&category=men" class="btn btn-primary" style="background: white; color: black; font-size: 12px; padding: 8px 16px;">Shop Men</a>
            </div>
        </div>
        <div class="cat-item">
            <img src="assets/images/cat-women.jpg" alt="Women">
            <div class="cat-overlay">
                <h2>WOMEN</h2>
                <a href="index.php?page=products&category=women" class="btn btn-primary" style="background: white; color: black; font-size: 12px; padding: 8px 16px;">Shop Women</a>
            </div>
        </div>
        <div class="cat-item">
            <img src="assets/images/cat-kids.jpg" alt="Kids">
            <div class="cat-overlay">
                <h2>KIDS</h2>
                <a href="index.php?page=products&category=kids" class="btn btn-primary" style="background: white; color: black; font-size: 12px; padding: 8px 16px;">Shop Kids</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="container">
    <h2 class="section-title">Trending Now</h2>
    <div class="product-grid">
        <?php 
        $products = getFeaturedProducts($pdo, 4);
        foreach($products as $p): 
            $image = $p['product_image'] ?: 'placeholder.jpg';
        ?>
        <div class="product-card">
            <?php if($p['is_new']): ?><div class="badge">New</div><?php endif; ?>
            <?php if(isset($p['total_stock']) && $p['total_stock'] > 0 && $p['total_stock'] <= 3): ?>
                <div class="badge" style="top: <?php echo $p['is_new'] ? '40px' : '10px'; ?>; background: #ff4757; color: white;">Only <?php echo $p['total_stock']; ?> Left</div>
            <?php endif; ?>
            <div class="product-image">
                <a href="index.php?page=product&id=<?php echo $p['id']; ?>">
                    <img src="assets/images/<?php echo $image; ?>" alt="<?php echo $p['name']; ?>">
                </a>
                <form action="includes/wishlist_handler.php" method="POST">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <button type="submit" style="position: absolute; bottom: 10px; right: 10px; background: white; border: none; width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); cursor: pointer;">
                        <i class="<?php echo isLoggedIn() && isInWishlist($pdo, $_SESSION['user_id'], $p['id']) ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                    </button>
                </form>
            </div>
            <div class="product-info">
                <div class="product-name"><?php echo $p['name']; ?></div>
                <div class="product-price"><?php echo formatPrice($p['price']); ?></div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if(empty($products)): ?>
            <div class="text-center" style="grid-column: 1/-1; padding: 40px; background: var(--light-bg); border: 1px dashed #ccc;">
                <p>No products featured yet. Add products via the Admin Panel.</p>
            </div>
        <?php endif; ?>
    </div>
    <div class="text-center mt-5">
        <a href="index.php?page=products" class="btn btn-outline">Explore All</a>
    </div>
</section>

<style>
.products-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: var(--spacing-xl);
    padding: var(--spacing-xl) 0;
}

.filters-sidebar {
    position: sticky;
    top: 100px;
    height: calc(100vh - 120px);
    overflow-y: auto;
    padding-right: var(--spacing-md);
}

.filter-section {
    margin-bottom: var(--spacing-xl);
    border-bottom: 1px solid var(--border-color);
    padding-bottom: var(--spacing-md);
}

.filter-title {
    font-weight: 900;
    text-transform: uppercase;
    font-size: 14px;
    margin-bottom: var(--spacing-md);
    letter-spacing: 1px;
}

.filter-list li {
    margin-bottom: 8px;
    font-size: 14px;
}

.filter-list a {
    color: var(--light-text);
}

.filter-list a:hover, .filter-list a.active {
    color: var(--primary-color);
    font-weight: 700;
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-lg);
}

.sort-select {
    padding: 8px 12px;
    border: 1px solid var(--border-color);
    outline: none;
    font-size: 14px;
}

@media (max-width: 992px) {
    .products-layout {
        grid-template-columns: 1fr;
    }
    .filters-sidebar {
        display: none; /* Mobile filters can be a modal later */
    }
}
</style>

<?php
$categoryId = $_GET['category'] ?? null;
$sortBy = $_GET['sort'] ?? 'newest';
$query = $_GET['q'] ?? '';

// Temporary simplification of the search function for this page
$sql = "SELECT p.*, pi.image as product_image,
        (SELECT SUM(stock_quantity) FROM product_variants WHERE product_id = p.id) as total_stock
        FROM products p 
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1 
        WHERE p.status = 'active'";

$params = [];
if ($categoryId) {
    // If it's a slug, we might need to get ID, but for now we assume ID or handle slug
    if (is_numeric($categoryId)) {
        $sql .= " AND p.category_id = ?";
        $params[] = $categoryId;
    } else {
        $sql .= " AND p.category_id IN (SELECT id FROM categories WHERE slug = ?)";
        $params[] = $categoryId;
    }
}

if ($query) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
}

switch($sortBy) {
    case 'price_low': $sql .= " ORDER BY p.price ASC"; break;
    case 'price_high': $sql .= " ORDER BY p.price DESC"; break;
    case 'newest': $sql .= " ORDER BY p.created_at DESC"; break;
    default: $sql .= " ORDER BY p.created_at DESC"; break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active'")->fetchAll();
?>

<div class="container">
    <div class="products-layout">
        <!-- Sidebar Filters -->
        <aside class="filters-sidebar">
            <div class="filter-section">
                <h3 class="filter-title">Categories</h3>
                <ul class="filter-list">
                    <li><a href="index.php?page=products" class="<?php echo !$categoryId ? 'active' : ''; ?>">All Products</a></li>
                    <?php foreach($categories as $cat): ?>
                        <li><a href="index.php?page=products&category=<?php echo $cat['slug']; ?>" class="<?php echo $categoryId == $cat['slug'] ? 'active' : ''; ?>"><?php echo $cat['name']; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="filter-section">
                <h3 class="filter-title">Price Range</h3>
                <ul class="filter-list">
                    <li><a href="#">Under ₹1,000</a></li>
                    <li><a href="#">₹1,000 - ₹2,500</a></li>
                    <li><a href="#">₹2,500 - ₹5,000</a></li>
                    <li><a href="#">Over ₹5,000</a></li>
                </ul>
            </div>

            <div class="filter-section">
                <h3 class="filter-title">Size</h3>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px;">
                    <button style="padding: 10px 0; border: 1px solid var(--border-color); background: white; font-size: 12px;">S</button>
                    <button style="padding: 10px 0; border: 1px solid var(--border-color); background: white; font-size: 12px;">M</button>
                    <button style="padding: 10px 0; border: 1px solid var(--border-color); background: white; font-size: 12px;">L</button>
                    <button style="padding: 10px 0; border: 1px solid var(--border-color); background: white; font-size: 12px;">XL</button>
                </div>
            </div>
        </aside>

        <!-- Product Grid -->
        <section>
            <div class="products-header">
                <div>
                    <h2 style="font-weight: 900; text-transform: uppercase;">
                        <?php 
                        if ($categoryId) {
                            foreach($categories as $cat) if($cat['slug'] == $categoryId) echo $cat['name'];
                        } else {
                            echo "All Collections";
                        }
                        ?>
                    </h2>
                    <p style="font-size: 12px; color: var(--light-text);"><?php echo count($products); ?> Products found</p>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 12px; font-weight: 700;">SORT BY</span>
                    <select class="sort-select" onchange="location.href='index.php?page=products&category=<?php echo $categoryId; ?>&sort='+this.value">
                        <option value="newest" <?php echo $sortBy == 'newest' ? 'selected' : ''; ?>>Newest</option>
                        <option value="price_low" <?php echo $sortBy == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sortBy == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <div class="product-grid">
                <?php foreach($products as $p): 
                    $image = $p['product_image'] ?: 'placeholder.jpg';
                ?>
                <div class="product-card">
                    <?php if(isset($p['total_stock']) && $p['total_stock'] > 0 && $p['total_stock'] <= 3): ?>
                        <div style="position: absolute; top: 10px; left: 10px; background: #ff4757; color: white; padding: 4px 12px; font-size: 10px; font-weight: 900; text-transform: uppercase; z-index: 10;">Only <?php echo $p['total_stock']; ?> Left</div>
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
                    <div style="text-align: center; padding: 100px 0; grid-column: 1/-1;">
                        <i class="fa-solid fa-cloud-moon" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                        <p>No products found in this category.</p>
                        <a href="index.php?page=products" class="btn btn-primary mt-3">View All</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> | Official Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="top-bar">
        Free Shipping on orders over ₹999 | Join the BLACKHEAD Club
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert-container alert-success">
            <div class="container">
                <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert-container alert-error">
            <div class="container">
                <i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        </div>
    <?php endif; ?>
    
    <header>
        <div class="container navbar">
            <a href="index.php" class="logo">BLACKHEAD</a>
            
            <nav class="nav-links">
                <a href="index.php?page=products&category=men">Men</a>
                <a href="index.php?page=products&category=women">Women</a>
                <a href="index.php?page=products&category=kids">Kids</a>
                <a href="index.php?page=products&collection=new">New Arrivals</a>
            </nav>
            
            <div class="nav-icons">
                <form action="index.php" method="GET" class="search-form" style="display: flex; align-items: center; background: var(--light-bg); padding: 5px 15px; border-radius: 20px;">
                    <input type="hidden" name="page" value="products">
                    <input type="text" name="q" placeholder="Search products..." style="background: none; border: none; outline: none; font-size: 13px; width: 150px;" value="<?php echo $_GET['q'] ?? ''; ?>">
                    <button type="submit" style="background: none; border: none; cursor: pointer; color: var(--primary-color);">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
                <a href="index.php?page=wishlist" style="margin-left: 10px;"><i class="fa-regular fa-heart"></i></a>
                <a href="index.php?page=cart" style="position: relative;">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php $count = getCartCount($pdo); if($count > 0): ?>
                        <span style="position: absolute; top: -8px; right: -8px; background: var(--error-color); color: #white; border-radius: 50%; width: 18px; height: 18px; font-size: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                            <?php echo $count; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="index.php?page=<?php echo isLoggedIn() ? 'account' : 'login'; ?>" style="display: flex; align-items: center; gap: 5px;">
                    <i class="fa-regular fa-user"></i>
                    <?php if(isLoggedIn()): ?>
                        <span style="font-size: 12px; font-weight: 700;"><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>
    <main>

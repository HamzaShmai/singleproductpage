<?php
if (!isset($product)) {
    $product = require __DIR__ . '/../data/product.php';
}
$page_title = ($product['name'] ?? 'Product') . ' – impleway.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Top utility bar -->
<div class="top-bar">
    <div class="container top-bar__inner">
        <div class="top-bar__left">
            <a href="#">NEWSLETTER</a>
            <a href="#">CONTACT US</a>
            <a href="#">FAQS</a>
            <span class="top-bar__promo">FREE SHIPPING FOR ALL ORDERS OF $150</span>
        </div>
        <div class="top-bar__right">
            <a href="#" class="top-bar__link">
                <i class="fa-solid fa-code-compare"></i> COMPARE
                <span class="badge">0</span>
            </a>
            <a href="#" class="top-bar__link">
                <i class="fa-regular fa-heart"></i> WISHLIST
                <span class="badge">0</span>
            </a>
            <a href="#" class="top-bar__link">
                <i class="fa-regular fa-user"></i> LOGIN / REGISTER
            </a>
        </div>
    </div>
</div>

<!-- Main header -->
<header class="main-header">
    <div class="container main-header__inner">
        <a href="#" class="logo">
            <span class="logo__icon" aria-hidden="true">
                <svg viewBox="0 0 40 40" width="36" height="36">
                    <circle cx="20" cy="20" r="19" fill="#83b735"/>
                    <path d="M20 8c-1.2 4-4 7-7 9 2 .5 4 1.5 5 3.5V30h4V20.5c1-2 3-3 5-3.5-3-2-5.8-5-7-9.5z" fill="#fff"/>
                    <rect x="18.5" y="28" width="3" height="5" rx="1" fill="#fff"/>
                </svg>
            </span>
            <span class="logo__text">impleway<span class="logo__dot">.</span></span>
        </a>

        <nav class="main-nav" aria-label="Primary">
            <ul>
                <li><a href="#">HOME <i class="fa-solid fa-chevron-down"></i></a></li>
                <li><a href="#">SHOP <i class="fa-solid fa-chevron-down"></i></a></li>
                <li><a href="#">BLOG <i class="fa-solid fa-chevron-down"></i></a></li>
                <li><a href="#">PAGES <i class="fa-solid fa-chevron-down"></i></a></li>
                <li><a href="#">ELEMENTS <i class="fa-solid fa-chevron-down"></i></a></li>
                <li><a href="#" class="nav-buy">BUY</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="#" class="header-actions__text">PURCHASE THEME</a>
            <a href="#" class="header-actions__text header-actions__offer">SPECIAL OFFER</a>
            <div class="social-circle">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
</header>

<!-- Search / categories bar -->
<div class="search-bar">
    <div class="container search-bar__inner">
        <button type="button" class="btn-categories">
            <i class="fa-solid fa-bars"></i>
            BROWSE CATEGORIES
            <i class="fa-solid fa-chevron-down"></i>
        </button>

        <form class="search-form" action="#" method="get" role="search">
            <input type="search" name="s" placeholder="Search for products" aria-label="Search for products">
            <div class="search-form__cat">
                <select name="product_cat" aria-label="Select category">
                    <option value="">Select category</option>
                    <option value="black-friday">Black friday</option>
                    <option value="accessories">Accessories</option>
                    <option value="gifts">Gifts</option>
                </select>
            </div>
            <button type="submit" class="search-form__submit" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <div class="support-info">
            <div class="support-info__icon"><i class="fa-solid fa-phone"></i></div>
            <div class="support-info__text">
                <span class="support-info__label">24/7 SUPPORT</span>
                <a href="tel:+73099321312">+73 099 321 312</a>
            </div>
        </div>

        <a href="#" class="cart-widget">
            <span class="cart-widget__icon">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-widget__count">0</span>
            </span>
            <span class="cart-widget__meta">
                <strong>$0.00</strong>
                <small>0 items</small>
            </span>
        </a>
    </div>
</div>

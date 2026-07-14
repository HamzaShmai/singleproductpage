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
        <a href="index.html" class="logo">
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
            <ul class="main-nav__list">

                <!-- HOME -->
                <li class="has-mega">
                    <a href="#" class="main-nav__link">HOME <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="mega-menu mega-menu--home">
                        <div class="mega-menu__inner mega-menu__inner--cols">
                            <div class="mega-col">
                                <h5>DEMOS</h5>
                                <ul>
                                    <li><a href="#">Furniture</a></li>
                                    <li><a href="#">Electronics</a></li>
                                    <li><a href="#">Fashion</a></li>
                                    <li><a href="#">Jewellery <span class="mega-badge mega-badge--hot">HOT</span></a></li>
                                    <li><a href="#">Organic Food</a></li>
                                    <li><a href="#">Marketplace</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>MORE DEMOS</h5>
                                <ul>
                                    <li><a href="#">Watches</a></li>
                                    <li><a href="#">Books</a></li>
                                    <li><a href="#">Beauty</a></li>
                                    <li><a href="#">Sportswear</a></li>
                                    <li><a href="#">Toys</a></li>
                                    <li><a href="#">Minimal</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>LAYOUTS</h5>
                                <ul>
                                    <li><a href="#">Default home</a></li>
                                    <li><a href="#">Boxed layout</a></li>
                                    <li><a href="#">Fullscreen slider</a></li>
                                    <li><a href="#">Categories tiles</a></li>
                                    <li><a href="#">With sidebar</a></li>
                                    <li><a href="#">Landing page</a></li>
                                </ul>
                            </div>
                            <div class="mega-col mega-col--promo">
                                <div class="mega-promo">
                                    <img src="assets/images/mega/shop-promo.jpg" alt="New season collection">
                                    <h4>Discover new collections</h4>
                                    <p>Explore demos built for every store niche and style.</p>
                                    <a href="#" class="mega-promo__btn">VIEW DEMOS</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- SHOP -->
                <li class="has-mega">
                    <a href="#" class="main-nav__link">SHOP <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="mega-menu mega-menu--shop">
                        <div class="mega-menu__inner mega-menu__inner--sidebar">
                            <aside class="mega-sidebar">
                                <button type="button" class="mega-sidebar__item is-active" data-mega-panel="shop-pages">
                                    Shop Pages <i class="fa-solid fa-chevron-right"></i>
                                </button>
                                <button type="button" class="mega-sidebar__item" data-mega-panel="product-loop">
                                    Product Loop <i class="fa-solid fa-chevron-right"></i>
                                </button>
                                <button type="button" class="mega-sidebar__item" data-mega-panel="single-product">
                                    Single Product <i class="fa-solid fa-chevron-right"></i>
                                </button>
                                <button type="button" class="mega-sidebar__item" data-mega-panel="shop-features">
                                    Features <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </aside>

                            <div class="mega-panels">
                                <!-- Shop Pages -->
                                <div class="mega-panel is-active" id="shop-pages">
                                    <div class="mega-panel__grid">
                                        <div class="mega-col">
                                            <h5>SHOP LAYOUTS</h5>
                                            <ul>
                                                <li><a href="#">Filters area</a></li>
                                                <li><a href="#">AJAX Shop <span class="mega-badge mega-badge--hot">HOT</span></a></li>
                                                <li><a href="#">Hidden sidebar</a></li>
                                                <li><a href="#">No page heading</a></li>
                                                <li><a href="#">Small categories menu</a></li>
                                                <li><a href="#">Products list view</a></li>
                                                <li><a href="#">With background</a></li>
                                                <li><a href="#">Category description</a></li>
                                                <li><a href="#">Only categories</a></li>
                                                <li><a href="#">Header overlap</a></li>
                                                <li><a href="#">Infinite scrolling</a></li>
                                                <li><a href="#">Load more button</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>CUSTOM LAYOUTS</h5>
                                            <ul>
                                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                                    <li>
                                                        <a href="#">Custom shop page #<?php echo $i; ?>
                                                            <?php if ($i === 9): ?><span class="mega-badge mega-badge--best">BEST</span><?php endif; ?>
                                                        </a>
                                                    </li>
                                                <?php endfor; ?>
                                            </ul>
                                        </div>
                                        <div class="mega-col mega-col--promo">
                                            <div class="mega-promo">
                                                <img src="assets/images/mega/shop-promo.jpg" alt="Variable products with swatches">
                                                <h4>Advanced Variable products with swatches</h4>
                                                <p>Products variations colors and images without any additional plugins.</p>
                                                <a href="#" class="mega-promo__btn">VIEW MORE</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product Loop -->
                                <div class="mega-panel" id="product-loop" hidden>
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>PRODUCT STYLES</h5>
                                            <ul>
                                                <li><a href="#">Standard buttons</a></li>
                                                <li><a href="#">Button on hover</a></li>
                                                <li><a href="#">Icons on hover</a></li>
                                                <li><a href="#">Icons &amp; add to cart</a></li>
                                                <li><a href="#">Full info on hover</a></li>
                                                <li><a href="#">Info on hover</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>HOVER EFFECTS</h5>
                                            <ul>
                                                <li><a href="#">Swap image</a></li>
                                                <li><a href="#">Zoom image</a></li>
                                                <li><a href="#">Quick shop</a></li>
                                                <li><a href="#">Color swatches</a></li>
                                                <li><a href="#">Countdown timer</a></li>
                                                <li><a href="#">Stock progress</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>GRID OPTIONS</h5>
                                            <ul>
                                                <li><a href="#">2 columns</a></li>
                                                <li><a href="#">3 columns</a></li>
                                                <li><a href="#">4 columns</a></li>
                                                <li><a href="#">5 columns</a></li>
                                                <li><a href="#">6 columns</a></li>
                                                <li><a href="#">List view</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single Product -->
                                <div class="mega-panel" id="single-product" hidden>
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>PRODUCT LAYOUTS</h5>
                                            <ul>
                                                <li><a href="#">Standard</a></li>
                                                <li><a href="#">Accordion tabs</a></li>
                                                <li><a href="#">Sticky description</a></li>
                                                <li><a href="#">Extra content</a></li>
                                                <li><a href="#">With sidebar</a></li>
                                                <li><a href="#">Full width</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>GALLERY STYLES</h5>
                                            <ul>
                                                <li><a href="#">Thumbnails left</a></li>
                                                <li><a href="#">Thumbnails bottom</a></li>
                                                <li><a href="#">Grid images</a></li>
                                                <li><a href="#">Sticky images</a></li>
                                                <li><a href="#">Carousel</a></li>
                                                <li><a href="#">Zoom gallery</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>PRODUCT TYPES</h5>
                                            <ul>
                                                <li><a href="#">Simple product</a></li>
                                                <li><a href="#">Variable product</a></li>
                                                <li><a href="#">Grouped product</a></li>
                                                <li><a href="#">External product</a></li>
                                                <li><a href="#">With video</a></li>
                                                <li><a href="#">With 360 view</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Features -->
                                <div class="mega-panel" id="shop-features" hidden>
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>SHOP FEATURES</h5>
                                            <ul>
                                                <li><a href="#">Ajax filters</a></li>
                                                <li><a href="#">Wishlist</a></li>
                                                <li><a href="#">Compare</a></li>
                                                <li><a href="#">Quick view</a></li>
                                                <li><a href="#">Size guide</a></li>
                                                <li><a href="#">Price filter</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>CART &amp; CHECKOUT</h5>
                                            <ul>
                                                <li><a href="#">Mini cart</a></li>
                                                <li><a href="#">Side cart</a></li>
                                                <li><a href="#">Cart page</a></li>
                                                <li><a href="#">Checkout</a></li>
                                                <li><a href="#">My account</a></li>
                                                <li><a href="#">Order tracking</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>EXTRAS</h5>
                                            <ul>
                                                <li><a href="#">Product brands</a></li>
                                                <li><a href="#">Product labels</a></li>
                                                <li><a href="#">Recently viewed</a></li>
                                                <li><a href="#">Upsells</a></li>
                                                <li><a href="#">Cross sells</a></li>
                                                <li><a href="#">Related products</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- BLOG -->
                <li class="has-mega">
                    <a href="#" class="main-nav__link">BLOG <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="mega-menu mega-menu--blog">
                        <div class="mega-menu__inner mega-menu__inner--cols">
                            <div class="mega-col">
                                <h5>BLOG LAYOUTS</h5>
                                <ul>
                                    <li><a href="#">Blog default</a></li>
                                    <li><a href="#">Blog masonry</a></li>
                                    <li><a href="#">Blog grid</a></li>
                                    <li><a href="#">Blog list</a></li>
                                    <li><a href="#">Blog with sidebar</a></li>
                                    <li><a href="#">Blog full width</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>POST FORMATS</h5>
                                <ul>
                                    <li><a href="#">Standard post</a></li>
                                    <li><a href="#">Gallery post</a></li>
                                    <li><a href="#">Video post</a></li>
                                    <li><a href="#">Audio post</a></li>
                                    <li><a href="#">Quote post</a></li>
                                    <li><a href="#">Link post</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>SINGLE POST</h5>
                                <ul>
                                    <li><a href="#">Post with sidebar</a></li>
                                    <li><a href="#">Post full width</a></li>
                                    <li><a href="#">Post featured image</a></li>
                                    <li><a href="#">Post with comments</a></li>
                                    <li><a href="#">Author box</a></li>
                                    <li><a href="#">Related posts</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>BLOG ELEMENTS</h5>
                                <ul>
                                    <li><a href="#">Categories</a></li>
                                    <li><a href="#">Tags cloud</a></li>
                                    <li><a href="#">Recent posts</a></li>
                                    <li><a href="#">Search widget</a></li>
                                    <li><a href="#">Newsletter</a></li>
                                    <li><a href="#">Instagram feed</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- PAGES -->
                <li class="has-mega">
                    <a href="#" class="main-nav__link">PAGES <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="mega-menu mega-menu--pages">
                        <div class="mega-menu__inner mega-menu__inner--cols">
                            <div class="mega-col">
                                <h5>COMPANY</h5>
                                <ul>
                                    <li><a href="#">About us</a></li>
                                    <li><a href="#">Our team</a></li>
                                    <li><a href="#">Careers</a></li>
                                    <li><a href="#">Contact us</a></li>
                                    <li><a href="#">Store locations</a></li>
                                    <li><a href="#">FAQs</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>CUSTOMER</h5>
                                <ul>
                                    <li><a href="#">My account</a></li>
                                    <li><a href="#">Wishlist</a></li>
                                    <li><a href="#">Compare</a></li>
                                    <li><a href="#">Track order</a></li>
                                    <li><a href="#">Login / Register</a></li>
                                    <li><a href="#">Lost password</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>INFO PAGES</h5>
                                <ul>
                                    <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Terms &amp; Conditions</a></li>
                                    <li><a href="#">Shipping &amp; Delivery</a></li>
                                    <li><a href="#">Returns</a></li>
                                    <li><a href="#">Payment methods</a></li>
                                    <li><a href="#">Size guide</a></li>
                                </ul>
                            </div>
                            <div class="mega-col">
                                <h5>EXTRA</h5>
                                <ul>
                                    <li><a href="#">Coming soon</a></li>
                                    <li><a href="#">Maintenance</a></li>
                                    <li><a href="#">404 page</a></li>
                                    <li><a href="#">Typography</a></li>
                                    <li><a href="#">Portfolio</a></li>
                                    <li><a href="#">Landing</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- ELEMENTS -->
                <li class="has-mega">
                    <a href="#" class="main-nav__link">ELEMENTS <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="mega-menu mega-menu--elements">
                        <div class="mega-menu__inner mega-menu__inner--sidebar">
                            <aside class="mega-sidebar">
                                <button type="button" class="mega-sidebar__item is-active" data-mega-panel="elem-basic">
                                    Basic <i class="fa-solid fa-chevron-right"></i>
                                </button>
                                <button type="button" class="mega-sidebar__item" data-mega-panel="elem-content">
                                    Content <i class="fa-solid fa-chevron-right"></i>
                                </button>
                                <button type="button" class="mega-sidebar__item" data-mega-panel="elem-woocommerce">
                                    WooCommerce <i class="fa-solid fa-chevron-right"></i>
                                </button>
                                <button type="button" class="mega-sidebar__item" data-mega-panel="elem-extra">
                                    Extra <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </aside>
                            <div class="mega-panels">
                                <div class="mega-panel is-active" id="elem-basic">
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>TYPOGRAPHY</h5>
                                            <ul>
                                                <li><a href="#">Titles</a></li>
                                                <li><a href="#">Text blocks</a></li>
                                                <li><a href="#">Lists</a></li>
                                                <li><a href="#">Blockquotes</a></li>
                                                <li><a href="#">Dropcaps</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>BUTTONS</h5>
                                            <ul>
                                                <li><a href="#">Default buttons</a></li>
                                                <li><a href="#">Outlined buttons</a></li>
                                                <li><a href="#">3D buttons</a></li>
                                                <li><a href="#">Icon buttons</a></li>
                                                <li><a href="#">Button sizes</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>MEDIA</h5>
                                            <ul>
                                                <li><a href="#">Images</a></li>
                                                <li><a href="#">Video</a></li>
                                                <li><a href="#">Gallery</a></li>
                                                <li><a href="#">Icons</a></li>
                                                <li><a href="#">Banners</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="mega-panel" id="elem-content" hidden>
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>CONTENT BOXES</h5>
                                            <ul>
                                                <li><a href="#">Info boxes</a></li>
                                                <li><a href="#">Icon boxes</a></li>
                                                <li><a href="#">Services</a></li>
                                                <li><a href="#">Team members</a></li>
                                                <li><a href="#">Testimonials</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>SECTIONS</h5>
                                            <ul>
                                                <li><a href="#">Accordion</a></li>
                                                <li><a href="#">Tabs</a></li>
                                                <li><a href="#">Toggle</a></li>
                                                <li><a href="#">Timeline</a></li>
                                                <li><a href="#">Pricing tables</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>FORMS</h5>
                                            <ul>
                                                <li><a href="#">Contact form</a></li>
                                                <li><a href="#">Newsletter</a></li>
                                                <li><a href="#">Search form</a></li>
                                                <li><a href="#">Login form</a></li>
                                                <li><a href="#">Comment form</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="mega-panel" id="elem-woocommerce" hidden>
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>PRODUCTS</h5>
                                            <ul>
                                                <li><a href="#">Products grid</a></li>
                                                <li><a href="#">Products carousel</a></li>
                                                <li><a href="#">Product categories</a></li>
                                                <li><a href="#">Product tabs</a></li>
                                                <li><a href="#">Hot deals</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>WIDGETS</h5>
                                            <ul>
                                                <li><a href="#">Filter widgets</a></li>
                                                <li><a href="#">Price filter</a></li>
                                                <li><a href="#">Layered nav</a></li>
                                                <li><a href="#">Product tags</a></li>
                                                <li><a href="#">Top rated</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>CART</h5>
                                            <ul>
                                                <li><a href="#">Add to cart</a></li>
                                                <li><a href="#">Cart totals</a></li>
                                                <li><a href="#">Checkout fields</a></li>
                                                <li><a href="#">Order review</a></li>
                                                <li><a href="#">Payment methods</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="mega-panel" id="elem-extra" hidden>
                                    <div class="mega-panel__grid mega-panel__grid--3">
                                        <div class="mega-col">
                                            <h5>INTERACTIVE</h5>
                                            <ul>
                                                <li><a href="#">Countdown</a></li>
                                                <li><a href="#">Progress bar</a></li>
                                                <li><a href="#">Counter</a></li>
                                                <li><a href="#">Slider</a></li>
                                                <li><a href="#">Parallax</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>SOCIAL</h5>
                                            <ul>
                                                <li><a href="#">Social buttons</a></li>
                                                <li><a href="#">Share icons</a></li>
                                                <li><a href="#">Instagram</a></li>
                                                <li><a href="#">Twitter feed</a></li>
                                                <li><a href="#">Google map</a></li>
                                            </ul>
                                        </div>
                                        <div class="mega-col">
                                            <h5>MISC</h5>
                                            <ul>
                                                <li><a href="#">Divider</a></li>
                                                <li><a href="#">Spacer</a></li>
                                                <li><a href="#">Alert boxes</a></li>
                                                <li><a href="#">Tooltips</a></li>
                                                <li><a href="#">Popups</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- BUY -->
                <li>
                    <a href="#" class="main-nav__link nav-buy">BUY</a>
                </li>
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
        <div class="categories-dropdown">
            <button type="button" class="btn-categories" aria-expanded="false" aria-controls="cat-menu">
                <i class="fa-solid fa-bars"></i>
                BROWSE CATEGORIES
                <i class="fa-solid fa-chevron-down"></i>
            </button>

            <div class="cat-menu" id="cat-menu">
                <ul class="cat-list">
                    <li class="cat-item has-cat-mega">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-couch"></i> Furniture</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                        <div class="cat-mega">
                            <div class="cat-mega__cols">
                                <div class="cat-mega__col">
                                    <a href="#" class="cat-mega__thumb">
                                        <img src="assets/images/categories/clocks.jpg" alt="Clocks">
                                    </a>
                                    <h5>CLOCKS</h5>
                                    <ul>
                                        <li><a href="#">Mantel Clocks</a></li>
                                        <li><a href="#">Anniversary Clocks</a></li>
                                        <li><a href="#">Wall Clocks</a></li>
                                        <li><a href="#">Digital Clocks</a></li>
                                        <li><a href="#">Travel and Alarm</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <a href="#" class="cat-mega__thumb">
                                        <img src="assets/images/categories/tabletop.jpg" alt="Tabletop">
                                    </a>
                                    <h5>TABLETOP</h5>
                                    <ul>
                                        <li><a href="#">Pepper Shakers</a></li>
                                        <li><a href="#">Spice Jars</a></li>
                                        <li><a href="#">Dish Drainers</a></li>
                                        <li><a href="#">Cocktail Shakers</a></li>
                                        <li><a href="#">Utensil Holders</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <a href="#" class="cat-mega__thumb">
                                        <img src="assets/images/categories/kitchen.jpg" alt="Kitchen">
                                    </a>
                                    <h5>KITCHEN</h5>
                                    <ul>
                                        <li><a href="#">Oil Vinegar Sets</a></li>
                                        <li><a href="#">Bottle Racks</a></li>
                                        <li><a href="#">Chopping Boards</a></li>
                                        <li><a href="#">Vacuum Flasks</a></li>
                                        <li><a href="#">Utensil Holders</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <a href="#" class="cat-mega__thumb">
                                        <img src="assets/images/categories/lighting.jpg" alt="Lighting">
                                    </a>
                                    <h5>LIGHTING</h5>
                                    <ul>
                                        <li><a href="#">Interior Lighting</a></li>
                                        <li><a href="#">Ceiling Lamps</a></li>
                                        <li><a href="#">Wall Lamps</a></li>
                                        <li><a href="#">Floor Lamps</a></li>
                                        <li><a href="#">Outdoor Lighting</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="cat-mega__brands">
                                <span>ALESSI</span>
                                <span>eva solo</span>
                                <span>FLOS</span>
                                <span>HAY</span>
                                <span>vitra</span>
                                <span>MUUTO</span>
                            </div>
                        </div>
                    </li>
                    <li class="cat-item has-cat-mega">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-utensils"></i> Cooking</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                        <div class="cat-mega">
                            <div class="cat-mega__cols">
                                <div class="cat-mega__col">
                                    <h5>COOKWARE</h5>
                                    <ul>
                                        <li><a href="#">Pots &amp; Pans</a></li>
                                        <li><a href="#">Bakeware</a></li>
                                        <li><a href="#">Knives</a></li>
                                        <li><a href="#">Cutting Boards</a></li>
                                        <li><a href="#">Utensils</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>APPLIANCES</h5>
                                    <ul>
                                        <li><a href="#">Blenders</a></li>
                                        <li><a href="#">Toasters</a></li>
                                        <li><a href="#">Coffee Makers</a></li>
                                        <li><a href="#">Mixers</a></li>
                                        <li><a href="#">Kettles</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>DINING</h5>
                                    <ul>
                                        <li><a href="#">Plates</a></li>
                                        <li><a href="#">Bowls</a></li>
                                        <li><a href="#">Glasses</a></li>
                                        <li><a href="#">Cutlery</a></li>
                                        <li><a href="#">Serveware</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>STORAGE</h5>
                                    <ul>
                                        <li><a href="#">Food Containers</a></li>
                                        <li><a href="#">Jars</a></li>
                                        <li><a href="#">Organizers</a></li>
                                        <li><a href="#">Racks</a></li>
                                        <li><a href="#">Bins</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="cat-mega__brands">
                                <span>ALESSI</span>
                                <span>eva solo</span>
                                <span>FLOS</span>
                                <span>HAY</span>
                            </div>
                        </div>
                    </li>
                    <li class="cat-item has-cat-mega">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-gift"></i> Accessories</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                        <div class="cat-mega">
                            <div class="cat-mega__cols cat-mega__cols--3">
                                <div class="cat-mega__col">
                                    <h5>BAGS</h5>
                                    <ul>
                                        <li><a href="#">Handbags</a></li>
                                        <li><a href="#">Backpacks</a></li>
                                        <li><a href="#">Wallets</a></li>
                                        <li><a href="#">Travel Bags</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>JEWELRY</h5>
                                    <ul>
                                        <li><a href="#">Necklaces</a></li>
                                        <li><a href="#">Bracelets</a></li>
                                        <li><a href="#">Earrings</a></li>
                                        <li><a href="#">Rings</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>OTHER</h5>
                                    <ul>
                                        <li><a href="#">Scarves</a></li>
                                        <li><a href="#">Hats</a></li>
                                        <li><a href="#">Belts</a></li>
                                        <li><a href="#">Sunglasses</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="cat-item has-cat-mega">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-shirt"></i> Fashion</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                        <div class="cat-mega">
                            <div class="cat-mega__cols cat-mega__cols--3">
                                <div class="cat-mega__col">
                                    <h5>MEN</h5>
                                    <ul>
                                        <li><a href="#">T-Shirts</a></li>
                                        <li><a href="#">Shirts</a></li>
                                        <li><a href="#">Jeans</a></li>
                                        <li><a href="#">Jackets</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>WOMEN</h5>
                                    <ul>
                                        <li><a href="#">Dresses</a></li>
                                        <li><a href="#">Tops</a></li>
                                        <li><a href="#">Skirts</a></li>
                                        <li><a href="#">Activewear</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>KIDS</h5>
                                    <ul>
                                        <li><a href="#">Boys</a></li>
                                        <li><a href="#">Girls</a></li>
                                        <li><a href="#">Baby</a></li>
                                        <li><a href="#">Shoes</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="cat-item">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-regular fa-clock"></i> Clocks</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="cat-item">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-regular fa-lightbulb"></i> Lighting</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="cat-item">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-puzzle-piece"></i> Toys</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="cat-item">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-regular fa-hand"></i> Hand Made</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="cat-item">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-cube"></i> Minimalism</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                    <li class="cat-item has-cat-mega">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-tv"></i> Electronics</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                        <div class="cat-mega">
                            <div class="cat-mega__cols cat-mega__cols--3">
                                <div class="cat-mega__col">
                                    <h5>COMPUTERS</h5>
                                    <ul>
                                        <li><a href="#">Laptops</a></li>
                                        <li><a href="#">Desktops</a></li>
                                        <li><a href="#">Monitors</a></li>
                                        <li><a href="#">Accessories</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>PHONES</h5>
                                    <ul>
                                        <li><a href="#">Smartphones</a></li>
                                        <li><a href="#">Cases</a></li>
                                        <li><a href="#">Chargers</a></li>
                                        <li><a href="#">Headphones</a></li>
                                    </ul>
                                </div>
                                <div class="cat-mega__col">
                                    <h5>HOME TECH</h5>
                                    <ul>
                                        <li><a href="#">Smart Home</a></li>
                                        <li><a href="#">Cameras</a></li>
                                        <li><a href="#">Audio</a></li>
                                        <li><a href="#">Gaming</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="cat-item">
                        <a href="#">
                            <span class="cat-item__left"><i class="fa-solid fa-car"></i> Cars</span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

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

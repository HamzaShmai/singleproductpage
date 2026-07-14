<?php
$product = require __DIR__ . '/data/product.php';
require __DIR__ . '/includes/header.php';

$price_formatted = $product['currency'] . number_format($product['price'], 2);
?>

<main class="product-page">
    <div class="container">

        <!-- Breadcrumbs + product nav -->
        <div class="product-meta-bar">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <?php foreach ($product['breadcrumbs'] as $i => $crumb): ?>
                    <?php if ($i > 0): ?><span class="breadcrumbs__sep">/</span><?php endif; ?>
                    <?php if ($crumb['url']): ?>
                        <a href="<?php echo htmlspecialchars($crumb['url']); ?>"><?php echo htmlspecialchars($crumb['label']); ?></a>
                    <?php else: ?>
                        <span class="breadcrumbs__current"><?php echo htmlspecialchars($crumb['label']); ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <div class="product-nav">
                <a href="#" aria-label="Previous product"><i class="fa-solid fa-chevron-left"></i></a>
                <a href="#" aria-label="Product grid"><i class="fa-solid fa-th"></i></a>
                <a href="#" aria-label="Next product"><i class="fa-solid fa-chevron-right"></i></a>
            </div>
        </div>

        <!-- Product layout -->
        <div class="product-layout">

            <div class="product-gallery">
                <div class="product-gallery__main">
                    <img
                        src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                        width="600"
                        height="600"
                    >
                </div>
            </div>

            <div class="product-summary">
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>

                <p class="product-price"><?php echo htmlspecialchars($price_formatted); ?></p>

                <div class="product-excerpt">
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <form class="cart-form" action="#" method="post" id="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">

                    <div class="quantity">
                        <button type="button" class="quantity__btn quantity__minus" aria-label="Decrease quantity">−</button>
                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            class="quantity__input"
                            value="1"
                            min="1"
                            max="<?php echo (int) $product['stock']; ?>"
                            aria-label="Product quantity"
                        >
                        <button type="button" class="quantity__btn quantity__plus" aria-label="Increase quantity">+</button>
                    </div>

                    <button type="submit" class="btn-add-to-cart">ADD TO CART</button>
                </form>

                <div class="product-actions">
                    <a href="#"><i class="fa-solid fa-code-compare"></i> Compare</a>
                    <a href="#"><i class="fa-regular fa-heart"></i> Add to wishlist</a>
                    <a href="#"><i class="fa-solid fa-chart-line"></i> Track price</a>
                </div>

                <div class="product-category">
                    Category:
                    <a href="<?php echo htmlspecialchars($product['category_url']); ?>">
                        <?php echo htmlspecialchars($product['category']); ?>
                    </a>
                </div>

                <div class="product-share">
                    <span>Share:</span>
                    <a href="#" class="share-btn share-fb" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="share-btn share-x" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="share-btn share-li" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="share-btn share-pi" aria-label="Share on Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
                </div>
            </div>

        </div>

        <!-- Product tabs -->
        <?php
        $tabs = $product['tabs'];
        $desc = $tabs['description'];
        $reviews_count = (int) $product['reviews_count'];
        ?>
        <section class="product-tabs" aria-label="Product information">
            <div class="product-tabs__nav" role="tablist">
                <button
                    type="button"
                    class="product-tabs__tab is-active"
                    role="tab"
                    aria-selected="true"
                    aria-controls="tab-description"
                    id="tab-btn-description"
                    data-tab="description"
                >DESCRIPTION</button>
                <button
                    type="button"
                    class="product-tabs__tab"
                    role="tab"
                    aria-selected="false"
                    aria-controls="tab-reviews"
                    id="tab-btn-reviews"
                    data-tab="reviews"
                >REVIEWS (<?php echo $reviews_count; ?>)</button>
                <button
                    type="button"
                    class="product-tabs__tab"
                    role="tab"
                    aria-selected="false"
                    aria-controls="tab-shipping"
                    id="tab-btn-shipping"
                    data-tab="shipping"
                >SHIPPING &amp; DELIVERY</button>
            </div>

            <div
                class="product-tabs__panel is-active"
                id="tab-description"
                role="tabpanel"
                aria-labelledby="tab-btn-description"
            >
                <div class="desc-grid">
                    <div class="desc-col">
                        <h3><?php echo htmlspecialchars($desc['craftsmanship']['title']); ?></h3>
                        <?php foreach ($desc['craftsmanship']['paragraphs'] as $p): ?>
                            <p><?php echo htmlspecialchars($p); ?></p>
                        <?php endforeach; ?>
                    </div>

                    <div class="desc-col">
                        <h3><?php echo htmlspecialchars($desc['benefits']['title']); ?></h3>
                        <p><?php echo htmlspecialchars($desc['benefits']['intro']); ?></p>
                        <ul class="desc-features">
                            <?php foreach ($desc['benefits']['features'] as $feature): ?>
                                <li><i class="fa-solid fa-chevron-right" aria-hidden="true"></i> <?php echo htmlspecialchars($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="desc-col">
                        <h3><?php echo htmlspecialchars($desc['guide']['size_title']); ?></h3>
                        <p><em><?php echo htmlspecialchars($desc['guide']['size_text']); ?></em></p>

                        <h3 class="desc-subhead"><?php echo htmlspecialchars($desc['guide']['composition_title']); ?></h3>
                        <p><?php echo htmlspecialchars($desc['guide']['composition_text']); ?></p>

                        <h3 class="desc-subhead"><?php echo htmlspecialchars($desc['guide']['care_title']); ?></h3>
                        <p><?php echo htmlspecialchars($desc['guide']['care_text']); ?></p>
                    </div>
                </div>
            </div>

            <div
                class="product-tabs__panel"
                id="tab-reviews"
                role="tabpanel"
                aria-labelledby="tab-btn-reviews"
                hidden
            >
                <div class="reviews-empty">
                    <p>There are no reviews yet.</p>
                    <p class="reviews-empty__prompt">Be the first to review “<?php echo htmlspecialchars($product['name']); ?>”</p>
                </div>
            </div>

            <div
                class="product-tabs__panel"
                id="tab-shipping"
                role="tabpanel"
                aria-labelledby="tab-btn-shipping"
                hidden
            >
                <div class="shipping-content">
                    <h3><?php echo htmlspecialchars($tabs['shipping']['title']); ?></h3>
                    <?php foreach ($tabs['shipping']['paragraphs'] as $p): ?>
                        <p><?php echo htmlspecialchars($p); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Related products -->
        <?php $related = $product['related'] ?? []; ?>
        <?php if ($related): ?>
        <section class="related-products" aria-label="Related products">
            <h2 class="related-products__title">Related products</h2>

            <div class="related-slider" data-per-page="4">
                <button type="button" class="related-slider__arrow related-slider__arrow--prev" aria-label="Previous products">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="related-slider__viewport">
                    <div class="related-slider__track">
                        <?php foreach ($related as $item): ?>
                            <article class="related-card">
                                <a href="<?php echo htmlspecialchars($item['url']); ?>" class="related-card__image">
                                    <img
                                        src="<?php echo htmlspecialchars($item['image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['name']); ?>"
                                        loading="lazy"
                                    >
                                </a>
                                <h3 class="related-card__name">
                                    <a href="<?php echo htmlspecialchars($item['url']); ?>">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </a>
                                </h3>
                                <p class="related-card__cat"><?php echo htmlspecialchars($item['category']); ?></p>
                                <p class="related-card__price">
                                    <?php echo htmlspecialchars($product['currency'] . number_format($item['price'], 2)); ?>
                                </p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="button" class="related-slider__arrow related-slider__arrow--next" aria-label="Next products">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div class="related-slider__dots" role="tablist" aria-label="Related products pages"></div>
        </section>
        <?php endif; ?>
    </div>
</main>

<script src="assets/js/main.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

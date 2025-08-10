<?php
$pageTitle = 'Home';
require_once 'includes/header.php';


// Get featured products (first 4)
$featuredProducts = $db->getProducts(null, 4);
$categories = $db->getCategories();
?>

<!-- Hero Section -->
<section class="hero-section position-relative text-white">
    <div class="hero-bg">
        <img src="https://tse2.mm.bing.net/th/id/OIP.693ahoajW2XX_w7ALoA7HAHaEK?r=0&w=2048&h=1152&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Hero Image" class="w-100 h-100" style="object-fit: cover;">
    </div>
    <div class="hero-overlay"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row min-vh-50 align-items-center justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-4">Build Your Dream PC</h1>
                <p class="lead mb-4">Top-quality components for gaming, design, and productivity. Find everything you need right here.</p>
                <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Shop by Category</h2>
        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <a href="products.php?category=<?php echo urlencode($category['slug']); ?>" class="text-decoration-none text-center d-block category-card">
                    <div class="category-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                        <i class="fas fa-<?php echo $category['icon']; ?> fa-2x text-primary"></i>
                    </div>
                    <h6 class="fw-semibold"><?php echo htmlspecialchars($category['name']); ?></h6>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Featured Products</h2>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 product-card">
                    <div class="card-img-top position-relative">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="w-100" style="height: 250px; object-fit: cover;">
                        <?php if ($product['original_price']): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">SALE</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted"><?php echo htmlspecialchars($product['category_name']); ?></small>
                        <h6 class="card-title">
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                        </h6>
                        <div class="d-flex align-items-center mb-2">
                            <?php echo renderStars($product['rating']); ?>
                            <small class="text-muted ms-2">(<?php echo $product['reviews_count']; ?>)</small>
                        </div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-primary fs-5"><?php echo formatPrice($product['price']); ?></span>
                                    <?php if ($product['original_price']): ?>
                                    <small class="text-muted text-decoration-line-through"><?php echo formatPrice($product['original_price']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-outline-primary btn-sm add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Special Offer Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="card shadow-lg overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6">
                    <img src="http://gadgetsin.com/uploads/2018/04/avermedia_sonicwave_gh337_usb_7_1_gaming_headset_1.jpg" alt="Gaming keyboard" class="w-80 h-80" style="object-fit: cover;">
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <div class="card-body p-5">
                        <h3 class="fw-bold mb-3">Limited Time Offer</h3>
                        <p class="text-muted mb-4 fs-6">Get the new AVerMedia SonicWave 7.1 USB Gaming Headset for 25% off! Elevate your gaming experience with customizable lighting and responsive keys.</p>
                        <div class="d-flex align-items-center mb-4">
                            <span class="fw-bold text-primary" style="font-size: 2rem;">$89.99</span>
                            <span class="text-muted text-decoration-line-through ms-3 fs-5">$119.99</span>
                        </div>
                        <a href="./product-detail.php?id=3" class="btn btn-primary btn-lg">Claim Offer</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
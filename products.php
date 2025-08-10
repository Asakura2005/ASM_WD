<?php
$pageTitle = 'Products';
require_once 'includes/header.php';


// Get filter parameters
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : null;
$searchQuery = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

// Get products based on filters, now including search query
$products = $db->getProducts($categoryFilter, null, $searchQuery);
$categories = $db->getCategories();
?>

<div class="container py-4">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label">Search Products</label>
                        <form method="GET" action="products.php">
                            <?php if ($categoryFilter): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($categoryFilter); ?>">
                            <?php endif; ?>
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" 
                                       value="<?php echo htmlspecialchars($searchQuery); ?>" 
                                       placeholder="Search...">
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="mb-4">
                        <label class="form-label">Categories</label>
                        <div class="list-group">
                            <a href="products.php" class="list-group-item list-group-item-action <?php echo !$categoryFilter ? 'active' : ''; ?>">
                                All Categories
                            </a>
                            <?php foreach ($categories as $category): ?>
                            <a href="products.php?category=<?php echo urlencode($category['slug']); ?>" 
                               class="list-group-item list-group-item-action <?php echo $categoryFilter === $category['slug'] ? 'active' : ''; ?>">
                                <i class="fas fa-<?php echo $category['icon']; ?> me-2"></i>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold">
                    <?php if ($categoryFilter): ?>
                        <?php 
                        $currentCategory = array_filter($categories, function($cat) use ($categoryFilter) {
                            return $cat['slug'] === $categoryFilter;
                        });
                        echo htmlspecialchars(reset($currentCategory)['name']);
                        ?>
                    <?php else: ?>
                        All Products
                    <?php endif; ?>
                </h1>
                <span class="text-muted"><?php echo count($products); ?> products found</span>
            </div>

            <?php if (empty($products)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>No products found</h4>
                    <p class="text-muted">Try adjusting your search or filter criteria.</p>
                    <a href="products.php" class="btn btn-primary">View All Products</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-6 col-xl-4">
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
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
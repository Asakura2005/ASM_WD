<?php
require_once 'includes/header.php';


$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $db->getProductById($productId);

if (!$product) {
    header("HTTP/1.0 404 Not Found");
    echo "<div class='container py-5 text-center'><h2>Product not found</h2></div>";
    require_once 'includes/footer.php';
    exit();
}

$pageTitle = $product['name'];
$specs = json_decode($product['specs'], true);
?>

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo urlencode($product['category_slug']); ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="product-image-container">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="img-fluid rounded shadow">
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="product-info">
                <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="d-flex align-items-center mb-3">
                    <?php echo renderStars($product['rating']); ?>
                    <span class="ms-2 text-muted">(<?php echo $product['reviews_count']; ?> reviews)</span>
                </div>

                <div class="price-container mb-4">
                    <span class="price-current fw-bold text-primary" style="font-size: 2rem;">
                        <?php echo formatPrice($product['price']); ?>
                    </span>
                    <?php if ($product['original_price']): ?>
                    <span class="price-original text-muted text-decoration-line-through ms-2 fs-5">
                        <?php echo formatPrice($product['original_price']); ?>
                    </span>
                    <span class="badge bg-success ms-2">
                        Save <?php echo formatPrice($product['original_price'] - $product['price']); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <div class="description mb-4">
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <div class="add-to-cart-section mb-4">
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary btn-lg flex-grow-1 add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </button>
                        <button class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>

                <div class="stock-info mb-4">
                    <?php if ($product['stock_quantity'] > 0): ?>
                    <span class="badge bg-success">
                        <i class="fas fa-check me-1"></i><?php echo $product['stock_quantity']; ?> in stock
                    </span>
                    <?php else: ?>
                    <span class="badge bg-danger">
                        <i class="fas fa-times me-1"></i>Out of stock
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Specifications -->
    <?php if ($specs): ?>
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Specifications</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($specs as $key => $value): ?>
                        <div class="col-md-6 mb-2">
                            <strong><?php echo htmlspecialchars($key); ?>:</strong>
                            <span class="text-muted"><?php echo htmlspecialchars($value); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
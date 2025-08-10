<?php
$pageTitle = 'My Orders';
require_once 'includes/header.php';


if (!isLoggedIn()) {
    redirectTo('login.php');
}

$currentUser = getCurrentUser();
$orders = $db->getUserOrders($currentUser['id']);
?>

<div class="container py-4">
    <h1 class="fw-bold mb-4 text-center">Your Orders</h1>
    
    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <h4>You have no past orders</h4>
            <p class="text-muted">Start shopping to see your orders here.</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <strong>ORDER PLACED</strong><br>
                                <span class="text-muted"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="col-md-2">
                                <strong>TOTAL</strong><br>
                                <span class="text-muted"><?php echo formatPrice($order['total_amount']); ?></span>
                            </div>
                            <div class="col-md-3">
                                <strong>ORDER #</strong><br>
                                <span class="text-muted"><?php echo htmlspecialchars($order['order_number']); ?></span>
                            </div>
                            <div class="col-md-2">
                                <strong>STATUS</strong><br>
                                <?php
                                $badgeClass = '';
                                switch($order['status']) {
                                    case 'Delivered': $badgeClass = 'bg-success'; break;
                                    case 'Shipped': $badgeClass = 'bg-info'; break;
                                    case 'Processing': $badgeClass = 'bg-warning'; break;
                                    case 'Cancelled': $badgeClass = 'bg-danger'; break;
                                }
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo $order['status']; ?></span>
                            </div>
                            <div class="col-md-2 text-end">
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
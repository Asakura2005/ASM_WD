<?php
$pageTitle = 'Order Details';
require_once 'includes/header.php';
require_once 'config/database.php';

if (!isLoggedIn()) {
    redirectTo('login.php');
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$order = $db->getOrderById($orderId);

if (!$order) {
    showAlert('Order not found.', 'error');
    redirectTo('orders.php');
}

// Group order items by order_id (since getOrderById returns all items for an order)
$orderDetails = [];
foreach ($order as $item) {
    if (empty($orderDetails)) {
        $orderDetails = [
            'id' => $item['id'],
            'order_number' => $item['order_number'],
            'status' => $item['status'],
            'total_amount' => $item['total_amount'],
            'shipping_cost' => $item['shipping_cost'],
            'payment_method' => $item['payment_method'],
            'shipping_full_name' => $item['shipping_full_name'],
            'shipping_address' => $item['shipping_address'],
            'shipping_city' => $item['shipping_city'],
            'shipping_country' => $item['shipping_country'],
            'shipping_zip' => $item['shipping_zip'],
            'shipping_phone' => $item['shipping_phone'],
            'created_at' => $item['created_at'],
            'items' => []
        ];
    }
    $orderDetails['items'][] = [
        'product_name' => $item['product_name'],
        'product_price' => $item['product_price'],
        'quantity' => $item['quantity'],
        'subtotal' => $item['subtotal'],
        'image' => $item['image']
    ];
}

?>

<div class="container py-4">
    <h1 class="fw-bold mb-4 text-center">Order #<?php echo htmlspecialchars($orderDetails['order_number']); ?> Details</h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Order Status:</strong> <span class="badge bg-info"><?php echo htmlspecialchars($orderDetails['status']); ?></span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Order Date:</strong> <?php echo date('M j, Y H:i', strtotime($orderDetails['created_at'])); ?>
                        </div>
                    </div>
                    <hr>
                    <h6>Products:</h6>
                    <?php foreach ($orderDetails['items'] as $item): ?>
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" width="60" height="60" class="rounded me-3">
                            <div>
                                <h6 class="mb-0"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                <small class="text-muted"><?php echo formatPrice($item['product_price']); ?> x <?php echo $item['quantity']; ?></small>
                            </div>
                            <span class="ms-auto fw-bold"><?php echo formatPrice($item['subtotal']); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($orderDetails['total_amount'] - $orderDetails['shipping_cost']); ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Shipping:</span>
                        <span><?php echo formatPrice($orderDetails['shipping_cost']); ?></span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                        <span>Total:</span>
                        <span><?php echo formatPrice($orderDetails['total_amount']); ?></span>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($orderDetails['shipping_full_name']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($orderDetails['shipping_address']); ?>, <?php echo htmlspecialchars($orderDetails['shipping_city']); ?>, <?php echo htmlspecialchars($orderDetails['shipping_country']); ?> <?php echo htmlspecialchars($orderDetails['shipping_zip']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($orderDetails['shipping_phone']); ?></p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars(ucfirst($orderDetails['payment_method'])); ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Need Help?</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">If you have any questions about your order, please contact our support team.</p>
                    <a href="contact.php" class="btn btn-primary w-100">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
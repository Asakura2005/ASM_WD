<?php
$pageTitle = 'Checkout';
require_once 'includes/header.php';


// Get cart items
$sessionId = getSessionId();
$userId = isLoggedIn() ? getCurrentUser()['id'] : null;
$cartItems = $db->getCartItems($sessionId, $userId);

if (empty($cartItems)) {
    redirectTo('cart.php');
}

$subtotal = calculateCartTotal($cartItems);
$shipping = 15.00;
$total = $subtotal + $shipping;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process order logic here
    $orderNumber = generateOrderNumber();
    
    $orderData = [
        'order_number' => $orderNumber,
        'user_id' => $userId,
        'total_amount' => $total,
        'payment_method' => sanitizeInput($_POST['payment_method']),
        'shipping_full_name' => sanitizeInput($_POST['full_name']),
        'shipping_address' => sanitizeInput($_POST['address']),
        'shipping_city' => sanitizeInput($_POST['city']),
        'shipping_country' => sanitizeInput($_POST['country']),
        'shipping_zip' => sanitizeInput($_POST['zip']),
        'shipping_phone' => sanitizeInput($_POST['phone'])
    ];
    
    try {
        $orderId = $db->createOrder($orderData);
        $db->addOrderItems($orderId, $cartItems);
        showAlert('Order placed successfully! Your order number is ' . $orderNumber);

        // Clear cart
        $db->clearCart($sessionId, $userId);

        // Clear cart and redirect
        redirectTo('orders.php');
    } catch (Exception $e) {
        showAlert('Error placing order. Please try again.', 'error');
    }
}
?>

<div class="container py-4">
    <h1 class="fw-bold mb-4 text-center">Checkout</h1>

    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="checkout.php">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <!-- Shipping Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" 
                                       value="<?php echo $currentUser ? htmlspecialchars($currentUser['full_name']) : ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" 
                                   placeholder="123 Main St, Apartment, suite, or floor" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <select class="form-select" id="country" name="country" required>
                                    <option value="Vietnam">Vietnam</option>
                                    <option value="United States">United States</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="zip" class="form-label">ZIP Code</label>
                                <input type="text" class="form-control" id="zip" name="zip">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3 p-3 border rounded">
                            <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" checked>
                            <label class="form-check-label w-100" for="card">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-credit-card text-primary me-3"></i>
                                    <div>
                                        <div class="fw-semibold">Credit Card</div>
                                        <small class="text-muted">Pay with your credit or debit card.</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div id="card-details" class="mb-3 p-3 border rounded" style="display: block;">
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Card Number</label>
                                <input type="text" class="form-control" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_date" class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control" id="expiry_date" name="expiry_date" placeholder="MM/YY">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" name="cvv" placeholder="XXX">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-check mb-3 p-3 border rounded">
                            <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer">
                            <label class="form-check-label w-100" for="bank_transfer">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-university text-primary me-3"></i>
                                    <div>
                                        <div class="fw-semibold">Bank Transfer (VietQR)</div>
                                        <small class="text-muted">Scan the QR code to pay with your banking app.</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div id="bank-transfer-details" class="mb-3 p-3 border rounded" style="display: none;">
                            <h6>MBBANK (Ngân hàng Quân đội)</h6>
                            <p class="mb-1"><strong>Tên:</strong> Trần Tiến Hoàng</p>
                            <p class="mb-1"><strong>STK:</strong> 0396944022</p>
                            <p class="text-muted">Vui lòng chuyển khoản với nội dung là mã đơn hàng của bạn.</p>
                            <img src="/WEDPROJECT/project/imag/qr.jpg" alt="QR Code" class="img-fluid mb-3 mx-auto d-block" width="500" height="500">
                            <div id="payment-status-message" class="alert alert-info text-center mt-3" style="display: none;"></div>
                            <button type="button" id="bank-transfer-paid-button" class="btn btn-success w-100 mt-3">Payment has been successfully made.</button>
                        </div>
                        
                        <div class="form-check mb-3 p-3 border rounded">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                            <label class="form-check-label w-100" for="cod">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-truck text-primary me-3"></i>
                                    <div>
                                        <div class="fw-semibold">Cash on Delivery</div>
                                        <small class="text-muted">Pay in cash when your order is delivered.</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cartItems as $item): ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                 width="50" height="50" class="rounded me-3">
                            <div>
                                <div class="fw-semibold"><?php echo htmlspecialchars($item['name']); ?></div>
                                <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                            </div>
                        </div>
                        <span class="fw-bold"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                    </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span><?php echo formatPrice($shipping); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Place Order</button>
                </div>
            </div>
        </div>
            </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
<?php
require_once 'config/session.php';
require_once 'config/database.php';
$pageTitle = 'Shopping Cart';
require_once 'includes/header.php';

$sessionId = getSessionId();
$userId = isLoggedIn() ? getCurrentUser()['id'] : null;

// Handle cart actions (update, remove)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        $cartItemId = $_POST['cart_item_id'];
        $quantity = $_POST['quantity'];
        $db->updateCartItemQuantity($cartItemId, $quantity, $sessionId, $userId);
    } elseif (isset($_POST['remove_from_cart'])) {
        $cartItemId = $_POST['cart_item_id'];
        $db->removeCartItem($cartItemId, $sessionId, $userId);
    }
    header('Location: cart.php');
    exit;
}

$cartItems = $db->getCartItems($sessionId, $userId);
$subtotal = 0;
?>

<div class="container py-5">
    <h1 class="mb-4">Your Shopping Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h4>Your cart is empty.</h4>
            <p class="text-muted">Browse our products and add items to your cart.</p>
            <a href="products.php" class="btn btn-primary">Shop Now</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <?php $subtotal += $item['price'] * $item['quantity']; ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-fluid rounded me-3" style="width: 80px;">
                                                    <div>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo formatPrice($item['price']); ?></td>
                                            <td>
                                                <form method="POST" action="cart.php" class="d-flex justify-content-center">
                                                    <input type="hidden" name="cart_item_id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" name="update_cart" value="-" class="btn btn-sm btn-outline-secondary quantity-btn" data-action="decrease">-</button>
                                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" class="form-control form-control-sm text-center mx-2 quantity-input">
                                                    <button type="submit" name="update_cart" value="+" class="btn btn-sm btn-outline-secondary quantity-btn" data-action="increase">+</button>
                                                </form>
                                            </td>
                                            <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                            <td>
                                                <form method="POST" action="cart.php">
                                                    <input type="hidden" name="cart_item_id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" name="remove_from_cart" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Cart Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="d-grid mt-4">
                            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
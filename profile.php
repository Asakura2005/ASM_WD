<?php
$pageTitle = 'My Account';
require_once 'includes/header.php';


if (!isLoggedIn()) {
    redirectTo('login.php');
}

$currentUser = getCurrentUser();

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logoutUser();
    showAlert('You have been logged out successfully.');
    redirectTo('index.php');
}

// Get recent orders
$recentOrders = $db->getUserOrders($currentUser['id']);
$recentOrders = array_slice($recentOrders, 0, 5); // Get last 5 orders
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">My Account</h1>
        <a href="profile.php?action=logout" class="btn btn-outline-secondary">Logout</a>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button">
                Profile
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button">
                Order History
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button">
                Change Password
            </button>
        </li>
    </ul>

    <div class="tab-content" id="profileTabsContent">
        <!-- Profile Tab -->
        <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">User Profile</h5>
                    <small class="text-muted">Manage your account settings.</small>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($currentUser['email']); ?>" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Orders Tab -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Recent Orders</h5>
                    <small class="text-muted">Check the status of your 5 most recent orders.</small>
                </div>
                <div class="card-body">
                    <?php if (empty($recentOrders)): ?>
                        <p class="text-muted text-center">You have no recent orders.</p>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                        <div class="border p-3 rounded mb-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Order ID</strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($order['order_number']); ?></span>
                                </div>
                                <div class="col-md-2">
                                    <strong>Date</strong><br>
                                    <span class="text-muted"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></span>
                                </div>
                                <div class="col-md-2">
                                    <strong>Total</strong><br>
                                    <span class="text-muted"><?php echo formatPrice($order['total_amount']); ?></span>
                                </div>
                                <div class="col-md-2">
                                    <strong>Status</strong><br>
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
                                <div class="col-md-3 text-end">
                                    <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary btn-sm">View Order</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="card-footer text-center">
                    <a href="orders.php" class="btn btn-link">View All Orders</a>
                </div>
            </div>
        </div>

        <!-- Password Tab -->
        <div class="tab-pane fade" id="password" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Change Password</h5>
                    <small class="text-muted">Update your password here. After saving, you'll be logged out.</small>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password">
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
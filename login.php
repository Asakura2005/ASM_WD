<?php
$pageTitle = 'Login';
require_once 'includes/header.php';


// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        showAlert('Please fill in all fields.', 'error');
    } else {
        $user = $db->loginUser($email, $password);
        if ($user) {
            loginUser($user);
            showAlert('Welcome back, ' . $user['full_name'] . '!');
            redirectTo('profile.php');
        } else {
            showAlert('Invalid email or password.', 'error');
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-header text-center">
                    <h2 class="fw-bold">Login</h2>
                    <p class="text-muted mb-0">Enter your email below to login to your account.</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="login.php">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="m@example.com" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Sign in</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        Don't have an account? 
                        <a href="register.php" class="text-decoration-none">Sign up</a>
                    </small>
                </div>
            </div>
            
            <!-- Demo credentials -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="card-title">Demo Credentials:</h6>
                    <p class="card-text mb-0">
                        <strong>Email:</strong> admin@example.com<br>
                        <strong>Password:</strong> admin123
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
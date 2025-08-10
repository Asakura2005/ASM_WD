<?php
// Database configuration
class Database {
    private $host = 'localhost';
    private $dbname = 'hung_ban_do';
    private $username = 'root';
    private $password = '';
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function clearCart($sessionId, $userId = null) {
        $sql = "DELETE FROM cart_items WHERE session_id = :session_id";
        
        if ($userId) {
            $sql .= " OR user_id = :user_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':session_id', $sessionId);
        
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        return $stmt->execute();
    }

    public function getConnection() {
        return $this->pdo;
    }

    // Get all products with optional category and search filters
    public function getProducts($category = null, $limit = null, $searchQuery = null) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active'";
        
        $params = [];

        if (!empty($category)) {
            $sql .= " AND c.slug = :category";
            $params[':category'] = $category;
        }

        if (!empty($searchQuery)) {
            $sql .= " AND (p.name LIKE :search_name OR p.description LIKE :search_desc)";
            $params[':search_name'] = '%' . $searchQuery . '%';
            $params[':search_desc'] = '%' . $searchQuery . '%';
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Get single product by ID
    public function getProductById($id) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id AND p.status = 'active'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Get all categories
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // User authentication
    public function loginUser($email, $password) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function registerUser($fullName, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, email, password) VALUES (:full_name, :email, :password)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':full_name', $fullName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                // Unique constraint violation (email already exists)
                return false;
            }
            throw $e;
        }
    }

    // Get cart items for session
    public function getCartItems($sessionId, $userId = null) {
        $sql = "SELECT ci.*, p.name, p.price, p.image FROM cart_items ci
                JOIN products p ON ci.product_id = p.id
                WHERE ci.session_id = :session_id";
        
        if ($userId) {
            $sql .= " OR ci.user_id = :user_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':session_id', $sessionId);
        
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    

    public function addToCart($sessionId, $productId, $quantity, $userId = null) {
        // Check if item already exists
        $sql = "SELECT * FROM cart_items WHERE session_id = :session_id AND product_id = :product_id";
        if ($userId) {
            $sql .= " AND user_id = :user_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':session_id', $sessionId);
        $stmt->bindParam(':product_id', $productId);
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }
        $stmt->execute();
        $existingItem = $stmt->fetch();

        if ($existingItem) {
            // Update quantity
            $newQuantity = $existingItem['quantity'] + $quantity;
            $this->updateCartItemQuantity($existingItem['id'], $newQuantity, $sessionId, $userId);
        } else {
            // Insert new item
            $sql = "INSERT INTO cart_items (session_id, user_id, product_id, quantity) VALUES (:session_id, :user_id, :product_id, :quantity)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':session_id', $sessionId);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':product_id', $productId);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->execute();
        }
        return true;
    }
    public function updateCartItemQuantity($cartItemId, $quantity, $sessionId, $userId = null) {
        $sql = "UPDATE cart_items SET quantity = :quantity 
                WHERE id = :cart_item_id";
        
        if ($userId) {
            $sql .= " AND user_id = :user_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':cart_item_id', $cartItemId);
        
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        return $stmt->execute();
    }

    // Remove item from cart
    public function removeCartItem($cartItemId, $sessionId, $userId = null) {
        $sql = "DELETE FROM cart_items WHERE id = :cart_item_id";
        
        if ($userId) {
            $sql .= " AND user_id = :user_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':cart_item_id', $cartItemId);
        
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        return $stmt->execute();
    }

    public function getCartItemCount($sessionId, $userId = null) {
        $sql = "SELECT SUM(quantity) as total FROM cart_items WHERE session_id = :session_id";
        if ($userId) {
            $sql .= " OR user_id = :user_id";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':session_id', $sessionId);
        if ($userId) {
            $stmt->bindParam(':user_id', $userId);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    public function createOrder($orderData) {
        try {
            $this->pdo->beginTransaction();

            // Insert order
            $sql = "INSERT INTO orders (order_number, user_id, total_amount, payment_method, 
                    shipping_full_name, shipping_address, shipping_city, shipping_country, 
                    shipping_zip, shipping_phone) VALUES 
                    (:order_number, :user_id, :total_amount, :payment_method, 
                    :shipping_full_name, :shipping_address, :shipping_city, :shipping_country, 
                    :shipping_zip, :shipping_phone)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($orderData);
            $orderId = $this->pdo->lastInsertId();

            $this->pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // Get user orders
    public function getUserOrders($userId) {
        $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get order details
    public function getOrderById($orderId) {
        $sql = "SELECT o.*, oi.*, p.image FROM orders o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE o.id = :order_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':order_id', $orderId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function addOrderItems($orderId, $cartItems) {
        $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal) VALUES (:order_id, :product_id, :product_name, :product_price, :quantity, :subtotal)";
        $stmt = $this->pdo->prepare($sql);

        foreach ($cartItems as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $stmt->execute([
                ':order_id' => $orderId,
                ':product_id' => $item['product_id'],
                ':product_name' => $item['name'],
                ':product_price' => $item['price'],
                ':quantity' => $item['quantity'],
                ':subtotal' => $subtotal
            ]);
        }
        return true;
    }
}
?>
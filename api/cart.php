<?php
header('Content-Type: application/json');
require_once '../config/session.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    switch ($action) {
        case 'add':
            $productId = (int)($input['product_id'] ?? 0);
            $quantity = (int)($input['quantity'] ?? 1);
            $sessionId = getSessionId();
            $userId = isLoggedIn() ? getCurrentUser()['id'] : null;
            
            if ($productId > 0) {
                try {
                    $success = $db->addToCart($sessionId, $productId, $quantity, $userId);
                    $cartCount = $db->getCartItemCount($sessionId, $userId);
                    
                    echo json_encode([
                        'success' => $success,
                        'message' => $success ? 'Product added to cart!' : 'Failed to add product to cart.',
                        'cart_count' => $cartCount
                    ]);
                } catch (Exception $e) {
                    error_log('Error adding to cart: ' . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Failed to add product to cart. Please try again.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
            }
            break;

        case 'update':
            $cartItemId = (int)($input['cart_item_id'] ?? 0);
            $quantity = (int)($input['quantity'] ?? 1);
            $sessionId = getSessionId();
            $userId = isLoggedIn() ? getCurrentUser()['id'] : null;

            if ($cartItemId > 0 && $quantity > 0) {
                try {
                    $success = $db->updateCartItemQuantity($cartItemId, $quantity, $sessionId, $userId);
                    $cartCount = $db->getCartItemCount($sessionId, $userId);
                    echo json_encode(['success' => $success, 'message' => 'Cart updated successfully.', 'cart_count' => $cartCount]);
                } catch (Exception $e) {
                    error_log('Error updating cart: ' . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Failed to update cart.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid data.']);
            }
            break;

        case 'remove':
            $cartItemId = (int)($input['cart_item_id'] ?? 0);
            $sessionId = getSessionId();
            $userId = isLoggedIn() ? getCurrentUser()['id'] : null;

            if ($cartItemId > 0) {
                try {
                    $success = $db->removeCartItem($cartItemId, $sessionId, $userId);
                    $cartCount = $db->getCartItemCount($sessionId, $userId);
                    echo json_encode([
                        'success' => $success,
                        'message' => $success ? 'Item removed from cart.' : 'Failed to remove item from cart.',
                        'cart_count' => $cartCount
                    ]);
                } catch (Exception $e) {
                    error_log('Error removing item from cart: ' . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Failed to remove item from cart.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid cart item ID.']);
            }
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
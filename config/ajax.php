<?php
require_once __DIR__ . '/../config/functions.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'cart_count' => 0, 'cart_total' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add_to_cart':
            if (isset($_POST['product_id'])) {
                $product = getProductById($_POST['product_id']);
                if ($product && $product['stock'] > 0) {
                    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
                    addToCart($_POST['product_id'], $quantity);
                    $response['success'] = true;
                    $response['message'] = 'Produit ajouté au panier!';
                    $response['cart_count'] = getCartCount();
                    $response['cart_total'] = getCartTotal();
                } else {
                    $response['message'] = 'Produit indisponible';
                }
            }
            break;
            
        case 'remove_from_cart':
            if (isset($_POST['product_id'])) {
                removeFromCart($_POST['product_id']);
                $response['success'] = true;
                $response['cart_count'] = getCartCount();
                $response['cart_total'] = getCartTotal();
            }
            break;
            
        case 'update_quantity':
            if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
                updateCartQuantity($_POST['product_id'], (int)$_POST['quantity']);
                $response['success'] = true;
                $response['cart_count'] = getCartCount();
                $response['cart_total'] = getCartTotal();
            }
            break;
            
        case 'mark_notification_read':
            if (isLoggedIn() && isset($_POST['notification_id'])) {
                markNotificationAsRead($_POST['notification_id'], $_SESSION['user_id']);
                $response['success'] = true;
                $response['unread_count'] = getUnreadNotificationsCount($_SESSION['user_id']);
            }
            break;
            
        case 'subscribe_newsletter':
            if (isset($_POST['email']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $response['success'] = true;
                $response['message'] = 'Merci de votre inscription!';
            } else {
                $response['message'] = 'Veuillez entrer une adresse email valide';
            }
            break;
    }
}

echo json_encode($response);
exit;

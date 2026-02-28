<?php
require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isGestionnaire() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'gestionnaire';
}

function isClient() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'client';
}

function getUser() {
    if (!isLoggedIn()) return null;
    
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/pages/connexion.php');
        exit;
    }
}

function redirectIfNotAdmin() {
    if (!isAdmin()) {
        header('Location: ' . SITE_URL);
        exit;
    }
}

function getCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    return $stmt->fetchAll();
}

function getCategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getProducts($limit = null, $category_id = null) {
    global $pdo;
    
    $sql = "SELECT p.*, c.nom as categorie_nom, u.nom as vendeur_nom 
            FROM produits p 
            LEFT JOIN categories c ON p.categorie_id = c.id 
            LEFT JOIN utilisateurs u ON p.id_vendeur = u.id 
            WHERE p.statut = 'actif'";
    
    if ($category_id) {
        $sql .= " AND p.categorie_id = ?";
    }
    
    $sql .= " ORDER BY p.date_ajout DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    
    if ($category_id) {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category_id]);
    } else {
        $stmt = $pdo->query($sql);
    }
    
    return $stmt->fetchAll();
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.nom as categorie_nom, u.nom as vendeur_nom 
                           FROM produits p 
                           LEFT JOIN categories c ON p.categorie_id = c.id 
                           LEFT JOIN utilisateurs u ON p.id_vendeur = u.id 
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getServices() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM services WHERE actif = 1 ORDER BY nom");
    return $stmt->fetchAll();
}

function getUserNotifications($user_id, $limit = 10) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT n.*, nu.lu, nu.date_lecture 
                               FROM notifications n 
                               JOIN notification_utilisateur nu ON n.id = nu.id_notification 
                               WHERE nu.id_utilisateur = ? 
                               ORDER BY n.date_creation DESC 
                               LIMIT ?");
        $stmt->execute([$user_id, (int)$limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

function getUnreadNotificationsCount($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count 
                               FROM notification_utilisateur 
                               WHERE id_utilisateur = ? AND lu = 0");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch();
        return $result ? (int)$result['count'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

function markNotificationAsRead($notification_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE notification_utilisateur 
                          SET lu = 1, date_lecture = NOW() 
                          WHERE id_notification = ? AND id_utilisateur = ?");
    $stmt->execute([$notification_id, $user_id]);
}

function createNotification($titre, $message, $type = 'systeme', $user_ids = null) {
    global $pdo;
    
    $stmt = $pdo->prepare("INSERT INTO notifications (titre, message, type) VALUES (?, ?, ?)");
    $stmt->execute([$titre, $message, $type]);
    $notification_id = $pdo->lastInsertId();
    
    if ($user_ids === 'all') {
        $users = $pdo->query("SELECT id FROM utilisateurs")->fetchAll();
        foreach ($users as $user) {
            $pdo->prepare("INSERT IGNORE INTO notification_utilisateur (id_notification, id_utilisateur) VALUES (?, ?)")
                ->execute([$notification_id, $user['id']]);
        }
    } elseif (is_array($user_ids)) {
        foreach ($user_ids as $user_id) {
            $pdo->prepare("INSERT IGNORE INTO notification_utilisateur (id_notification, id_utilisateur) VALUES (?, ?)")
                ->execute([$notification_id, $user_id]);
        }
    }
    
    return $notification_id;
}

function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

function updateCartQuantity($product_id, $quantity) {
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
}

function getCart() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }
    
    global $pdo;
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($placeholders) AND statut = 'actif'");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll();
    
    $cart = [];
    foreach ($products as $product) {
        $product['quantite'] = $_SESSION['cart'][$product['id']];
        $product['sous_total'] = $product['prix'] * $product['quantite'];
        $cart[] = $product;
    }
    
    return $cart;
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['sous_total'];
    }
    return $total;
}

function getCartCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    return array_sum($_SESSION['cart']);
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function createOrder($user_id, $adresse = '', $telephone = '', $notes = '') {
    global $pdo;
    
    $cart = getCart();
    if (empty($cart)) {
        return false;
    }
    
    $total = getCartTotal();
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO commandes (id_client, total, adresse_livraison, telephone, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $total, $adresse, $telephone, $notes]);
        $order_id = $pdo->lastInsertId();
        
        foreach ($cart as $item) {
            $stmt = $pdo->prepare("INSERT INTO details_commandes (id_commande, id_produit, quantite, prix) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantite'], $item['prix']]);
            
            $stmt = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantite'], $item['id']]);
        }
        
        $admins = $pdo->query("SELECT id FROM utilisateurs WHERE role = 'admin'")->fetchAll();
        $admin_ids = array_column($admins, 'id');
        
        createNotification(
            'Nouvelle commande #' . $order_id,
            'Une nouvelle commande de ' . number_format($total, 0, ',', ' ') . ' CFA a été passée.',
            'commande',
            $admin_ids
        );
        
        clearCart();
        
        $pdo->commit();
        return $order_id;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function getUserOrders($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE id_client = ? ORDER BY date_commande DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getOrderDetails($order_id) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT c.*, u.nom as client_nom, u.email as client_email 
                           FROM commandes c 
                           JOIN utilisateurs u ON c.id_client = u.id 
                           WHERE c.id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if (!$order) return null;
    
    $stmt = $pdo->prepare("SELECT dc.*, p.nom, p.image 
                           FROM details_commandes dc 
                           JOIN produits p ON dc.id_produit = p.id 
                           WHERE dc.id_commande = ?");
    $stmt->execute([$order_id]);
    $order['items'] = $stmt->fetchAll();
    
    return $order;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' CFA';
}

function formatDate($date) {
    return date('d/m/Y à H:i', strtotime($date));
}

function getStats() {
    global $pdo;
    
    $stats = [
        'total_users' => 0,
        'total_products' => 0,
        'total_orders' => 0,
        'total_revenue' => 0,
        'recent_orders' => [],
        'low_stock_products' => []
    ];
    
    try {
        $result = $pdo->query("SELECT COUNT(*) FROM utilisateurs");
        $stats['total_users'] = $result ? (int)$result->fetchColumn() : 0;
        
        $result = $pdo->query("SELECT COUNT(*) FROM produits WHERE statut = 'actif'");
        $stats['total_products'] = $result ? (int)$result->fetchColumn() : 0;
        
        $result = $pdo->query("SELECT COUNT(*) FROM commandes");
        $stats['total_orders'] = $result ? (int)$result->fetchColumn() : 0;
        
        $result = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM commandes WHERE statut != 'annulee'");
        $stats['total_revenue'] = $result ? (float)$result->fetchColumn() : 0;
        
        $recent = $pdo->query("SELECT c.*, u.nom as client_nom 
                               FROM commandes c 
                               LEFT JOIN utilisateurs u ON c.id_client = u.id 
                               ORDER BY c.date_commande DESC 
                               LIMIT 5");
        $stats['recent_orders'] = $recent ? $recent->fetchAll() : [];
        
        $low_stock = $pdo->query("SELECT * FROM produits WHERE stock < 5 AND stock > 0 AND statut = 'actif' LIMIT 5");
        $stats['low_stock_products'] = $low_stock ? $low_stock->fetchAll() : [];
    } catch (Exception $e) {
        // Retourne les valeurs par défaut en cas d'erreur
    }
    
    return $stats;
}

function uploadImage($file, $prefix = '') {
    if (!isset($file['name']) || empty($file['name'])) {
        return null;
    }
    
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_extensions)) {
        return null;
    }
    
    $new_filename = $prefix . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_extension;
    $upload_path = UPLOAD_DIR . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        return $new_filename;
    }
    
    return null;
}

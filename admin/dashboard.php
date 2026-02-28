<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/functions.php';

$page_title = 'Dashboard Admin';
redirectIfNotLoggedIn();
if (!isAdmin() && !isGestionnaire()) {
    header('Location: ' . SITE_URL);
    exit;
}

$stats = getStats();
$notifications = getUserNotifications($_SESSION['user_id'], 5);
$unread_count = getUnreadNotificationsCount($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - KABORE MultiTech Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/style.css">
    <style>
        .admin-header {
            background: var(--primary-dark);
            color: var(--white);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .admin-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-header .logo {
            color: var(--white);
            font-size: 22px;
            font-weight: 700;
        }
        .admin-header .logo span {
            color: var(--accent);
        }
        .admin-nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .admin-nav a {
            color: var(--white);
            opacity: 0.8;
            transition: var(--transition);
        }
        .admin-nav a:hover {
            opacity: 1;
        }
        .notification-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
            display: none;
            z-index: 200;
        }
        .notification-dropdown.active {
            display: block;
        }
        .notification-item {
            padding: 15px;
            border-bottom: 1px solid var(--gray);
            cursor: pointer;
            transition: var(--transition);
        }
        .notification-item:hover {
            background: var(--light-gray);
        }
        .notification-item.unread {
            background: #ebf8ff;
        }
        .notification-item h4 {
            color: var(--text-dark);
            font-size: 14px;
            margin-bottom: 5px;
        }
        .notification-item p {
            color: var(--text-light);
            font-size: 12px;
        }
    </style>
</head>
<body style="background: var(--light-gray);">
    <header class="admin-header">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="logo">
                KABORE <span>MultiTech</span> Admin
            </a>
            <nav class="admin-nav">
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Voir le site
                </a>
                <div class="notification-badge" style="position: relative;">
                    <a href="#" onclick="event.preventDefault(); document.querySelector('.notification-dropdown').classList.toggle('active');" style="color: white;">
                        <i class="fas fa-bell"></i>
                        <?php if ($unread_count > 0): ?>
                        <span class="count"><?php echo $unread_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="notification-dropdown">
                        <div style="padding: 15px; border-bottom: 1px solid var(--gray);">
                            <strong>Notifications</strong>
                        </div>
                        <?php if (empty($notifications)): ?>
                        <div style="padding: 20px; text-align: center; color: var(--text-light);">
                            Aucune notification
                        </div>
                        <?php else: ?>
                        <?php foreach ($notifications as $notif): ?>
                        <div class="notification-item <?php echo !$notif['lu'] ? 'unread' : ''; ?>" onclick="markNotificationRead(<?php echo $notif['id']; ?>)">
                            <h4><?php echo htmlspecialchars($notif['titre']); ?></h4>
                            <p><?php echo htmlspecialchars($notif['message']); ?></p>
                            <small style="color: var(--text-light);"><?php echo formatDate($notif['date_creation']); ?></small>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="<?php echo SITE_URL; ?>/pages/deconnexion.php">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar" style="min-height: calc(100vh - 70px);">
            <div class="sidebar-menu">
                <h3>Menu</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/utilisateurs/"><i class="fas fa-users"></i> Utilisateurs</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/produits/"><i class="fas fa-box"></i> Produits</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/commandes/"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/notifications/"><i class="fas fa-bell"></i> Notifications</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Dashboard</h1>
                <p>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_nom']); ?>!</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_users']; ?></h3>
                        <p>Total utilisateurs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-box"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_products']; ?></h3>
                        <p>Total produits</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_orders']; ?></h3>
                        <p>Total commandes</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-money-bill-wave"></i></div>
                    <div class="stat-info">
                        <h3><?php echo formatPrice($stats['total_revenue']); ?></h3>
                        <p>Chiffre d'affaires</p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <div class="data-table">
                    <h3 style="padding: 20px; border-bottom: 1px solid var(--gray); color: var(--primary-dark);">Commandes récentes</h3>
                    <?php if (empty($stats['recent_orders'])): ?>
                    <div style="padding: 30px; text-align: center; color: var(--text-light);">
                        Aucune commande pour le moment
                    </div>
                    <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Client</th>
                                <th>Total</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['recent_orders'] as $order): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['client_nom']); ?></td>
                                <td><?php echo formatPrice($order['total']); ?></td>
                                <td><span class="status-badge <?php echo $order['statut']; ?>"><?php echo str_replace('_', ' ', $order['statut']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>

                <div class="data-table">
                    <h3 style="padding: 20px; border-bottom: 1px solid var(--gray); color: var(--primary-dark);">Produits en stock faible</h3>
                    <?php if (empty($stats['low_stock_products'])): ?>
                    <div style="padding: 30px; text-align: center; color: var(--text-light);">
                        Tous les produits sont bien approvisionnés
                    </div>
                    <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['low_stock_products'] as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['nom']); ?></td>
                                <td><span style="color: var(--warning); font-weight: 600;"><?php echo $product['stock']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo SITE_URL; ?>/js/main.js"></script>
</body>
</html>

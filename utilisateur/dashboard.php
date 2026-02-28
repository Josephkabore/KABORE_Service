<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Mon Dashboard';
redirectIfNotLoggedIn();

$user = getUser();
$orders = getUserOrders($_SESSION['user_id']);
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
        .user-header { background: var(--primary-dark); color: white; padding: 15px 0; }
        .user-header .container { display: flex; justify-content: space-between; align-items: center; }
        .user-header a { color: white; }
    </style>
</head>
<body style="background: var(--light-gray); margin: 0;">
    <header class="user-header">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>" style="font-size: 22px; font-weight: bold; color: white;">KABORE <span style="color: var(--accent);">MultiTech</span></a>
            <nav style="display: flex; gap: 20px; align-items: center;">
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php"><i class="fas fa-store"></i> Boutique</a>
                <a href="#" style="position: relative;">
                    <i class="fas fa-bell"></i>
                    <?php if ($unread_count > 0): ?>
                    <span style="position: absolute; top: -8px; right: -8px; background: var(--danger); width: 18px; height: 18px; border-radius: 50%; font-size: 11px; display: flex; align-items: center; justify-content: center;"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo SITE_URL; ?>/utilisateur/profil.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_nom']); ?></a>
                <a href="<?php echo SITE_URL; ?>/pages/deconnexion.php"><i class="fas fa-sign-out-alt"></i></a>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar" style="min-height: calc(100vh - 70px);">
            <div class="sidebar-menu">
                <h3>Mon compte</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/profil.php"><i class="fas fa-user"></i> Mon profil</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php"><i class="fas fa-shopping-bag"></i> Mes commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_nom']); ?>!</h1>
                <p>Gérez vos commandes et votre profil</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-info">
                        <h3><?php echo count($orders); ?></h3>
                        <p>Mes commandes</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($orders, function($o) { return $o['statut'] === 'livree'; })); ?></h3>
                        <p>Livrées</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                    <div class="stat-info">
                        <h3><?php echo count(array_filter($orders, function($o) { return $o['statut'] === 'en_attente'; })); ?></h3>
                        <p>En attente</p>
                    </div>
                </div>
            </div>

            <h2 style="color: var(--primary-dark); margin-bottom: 20px;">Mes commandes récentes</h2>
            
            <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h3>Vous n'avez pas encore passé de commande</h3>
                <p>Découvrir notre boutique et passer votre première commande</p>
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php" class="btn btn-primary">Voir la boutique</a>
            </div>
            <?php else: ?>
            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo formatDate($order['date_commande']); ?></td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td><span class="status-badge <?php echo $order['statut']; ?>"><?php echo str_replace('_', ' ', $order['statut']); ?></span></td>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php?details=<?php echo $order['id']; ?>" class="view" style="padding: 6px 12px; background: var(--primary); color: white; border: none; border-radius: var(--radius); text-decoration: none;">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

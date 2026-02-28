<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Mes commandes';
redirectIfNotLoggedIn();

$orders = getUserOrders($_SESSION['user_id']);
$order_details = null;

if (isset($_GET['details'])) {
    $order_details = getOrderDetails((int)$_GET['details']);
    if ($order_details && $order_details['id_client'] != $_SESSION['user_id']) {
        $order_details = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - KABORE MultiTech</title>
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
            <nav style="display: flex; gap: 20px;">
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php"><i class="fas fa-store"></i> Boutique</a>
                <a href="<?php echo SITE_URL; ?>/utilisateur/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="<?php echo SITE_URL; ?>/utilisateur/profil.php"><i class="fas fa-user"></i> Profil</a>
                <a href="<?php echo SITE_URL; ?>/pages/deconnexion.php"><i class="fas fa-sign-out-alt"></i></a>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar" style="min-height: calc(100vh - 70px);">
            <div class="sidebar-menu">
                <h3>Mon compte</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/profil.php"><i class="fas fa-user"></i> Mon profil</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php" class="active"><i class="fas fa-shopping-bag"></i> Mes commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <?php if ($order_details): ?>
            <div class="dashboard-header">
                <a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php" class="btn btn-outline" style="margin-bottom: 20px;">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <h1>Commande #<?php echo $order_details['id']; ?></h1>
            </div>

            <div style="background: white; border-radius: var(--radius-lg); padding: 25px; margin-bottom: 25px; box-shadow: var(--shadow);">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <h4 style="color: var(--primary-dark); margin-bottom: 10px;">Informations</h4>
                        <p><strong>Date:</strong> <?php echo formatDate($order_details['date_commande']); ?></p>
                        <p><strong>Statut:</strong> <span class="status-badge <?php echo $order_details['statut']; ?>"><?php echo str_replace('_', ' ', $order_details['statut']); ?></span></p>
                    </div>
                    <div>
                        <h4 style="color: var(--primary-dark); margin-bottom: 10px;">Contact</h4>
                        <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($order_details['telephone']); ?></p>
                        <p><strong>Adresse:</strong> <?php echo htmlspecialchars($order_details['adresse_livraison']); ?></p>
                    </div>
                </div>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix</th>
                            <th>Quantité</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_details['items'] as $item): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <img src="<?php echo UPLOAD_URL . $item['image']; ?>" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius);" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-product.jpg'">
                                    <div><?php echo htmlspecialchars($item['nom']); ?></div>
                                </div>
                            </td>
                            <td><?php echo formatPrice($item['prix']); ?></td>
                            <td><?php echo $item['quantite']; ?></td>
                            <td><strong><?php echo formatPrice($item['prix'] * $item['quantite']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                            <td><strong style="font-size: 18px; color: var(--primary);"><?php echo formatPrice($order_details['total']); ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <?php else: ?>
            <div class="dashboard-header">
                <h1>Mes commandes</h1>
            </div>

            <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                Votre commande #<?php echo (int)$_GET['success']; ?> a été passée avec succès! Nous vous contacterons bientôt.
            </div>
            <?php endif; ?>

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
                        <?php foreach ($orders as $order): ?>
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
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

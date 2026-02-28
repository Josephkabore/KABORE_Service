<?php
require_once __DIR__ . '/../../config/functions.php';

$page_title = 'Gestion des commandes';
redirectIfNotLoggedIn();
if (!isAdmin() && !isGestionnaire()) {
    header('Location: ' . SITE_URL);
    exit;
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id = (int)$_POST['order_id'];
    $statut = sanitize($_POST['statut']);
    
    global $pdo;
    $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    $stmt->execute([$statut, $id]);
    
    $success = 'Statut de la commande mis à jour!';
}

$orders = $pdo->query("SELECT c.*, u.nom as client_nom, u.email as client_email 
                      FROM commandes c 
                      JOIN utilisateurs u ON c.id_client = u.id 
                      ORDER BY c.date_commande DESC")->fetchAll();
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
        .admin-header { background: var(--primary-dark); color: white; padding: 15px 0; }
        .admin-header .container { display: flex; justify-content: space-between; align-items: center; }
        .admin-header a { color: white; }
        .sidebar { background: var(--primary-dark); min-height: calc(100vh - 70px); padding: 30px 0; }
        .sidebar a { color: rgba(255,255,255,0.8); display: block; padding: 12px 20px; transition: var(--transition); }
        .sidebar a:hover, .sidebar a.active { background: var(--primary); color: white; }
    </style>
</head>
<body style="background: var(--light-gray); margin: 0;">
    <header class="admin-header">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" style="font-size: 22px; font-weight: bold; color: white;">KABORE <span style="color: var(--accent);">MultiTech</span> Admin</a>
            <nav style="display: flex; gap: 20px;">
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php" target="_blank"><i class="fas fa-external-link-alt"></i> Site</a>
                <a href="<?php echo SITE_URL; ?>/pages/deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div style="padding: 0 15px;">
                <h3 style="color: rgba(255,255,255,0.6); font-size: 12px; text-transform: uppercase; margin-bottom: 15px;">Menu</h3>
                <ul style="list-style: none;">
                    <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <?php if (isAdmin()): ?>
                    <li><a href="<?php echo SITE_URL; ?>/admin/utilisateurs/"><i class="fas fa-users"></i> Utilisateurs</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo SITE_URL; ?>/admin/produits/"><i class="fas fa-box"></i> Produits</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/commandes/" class="active"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Gestion des commandes</h1>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($order['client_nom']); ?></strong><br>
                                <small><?php echo htmlspecialchars($order['client_email']); ?></small>
                            </td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td><?php echo formatDate($order['date_commande']); ?></td>
                            <td><span class="status-badge <?php echo $order['statut']; ?>"><?php echo str_replace('_', ' ', $order['statut']); ?></span></td>
                            <td class="actions">
                                <form method="POST" style="display: inline-flex; gap: 5px;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="statut" style="padding: 6px; border: 1px solid var(--gray); border-radius: var(--radius);">
                                        <option value="en_attente" <?php echo $order['statut'] === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                        <option value="validee" <?php echo $order['statut'] === 'validee' ? 'selected' : ''; ?>>Validée</option>
                                        <option value="livree" <?php echo $order['statut'] === 'livree' ? 'selected' : ''; ?>>Livrée</option>
                                        <option value="annulee" <?php echo $order['statut'] === 'annulee' ? 'selected' : ''; ?>>Annulée</option>
                                    </select>
                                    <button type="submit" name="update_status" class="edit" style="padding: 6px 12px; background: var(--primary); color: white; border: none; border-radius: var(--radius); cursor: pointer;">
                                        <i class="fas fa-check"></i>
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
</body>
</html>

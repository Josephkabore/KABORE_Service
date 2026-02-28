<?php
require_once __DIR__ . '/../../config/functions.php';

$page_title = 'Notifications';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_notification'])) {
    $titre = sanitize($_POST['titre'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    $type = sanitize($_POST['type'] ?? 'systeme');
    $cible = sanitize($_POST['cible'] ?? 'all');
    
    if ($titre && $message) {
        createNotification($titre, $message, $type, $cible);
        $success = 'Notification envoyée avec succès!';
    }
}

$notifications = $pdo->query("SELECT * FROM notifications ORDER BY date_creation DESC LIMIT 50")->fetchAll();
$users = $pdo->query("SELECT id, nom, email, role FROM utilisateurs ORDER BY nom")->fetchAll();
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
                    <li><a href="<?php echo SITE_URL; ?>/admin/commandes/"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Gestion des notifications</h1>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <div style="background: white; border-radius: var(--radius-lg); padding: 25px; margin-bottom: 25px; box-shadow: var(--shadow);">
                <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Envoyer une notification</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Titre *</label>
                            <input type="text" name="titre" required>
                        </div>
                        <div class="form-group">
                            <label>Type</label>
                            <select name="type">
                                <option value="systeme">Système</option>
                                <option value="commande">Commande</option>
                                <option value="produit">Produit</option>
                                <option value="promotion">Promotion</option>
                                <option value="statut">Statut</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Envoyer à</label>
                        <select name="cible">
                            <option value="all">Tous les utilisateurs</option>
                            <option value="admin">Les administrateurs</option>
                            <option value="client">Les clients</option>
                            <option value="gestionnaire">Les gestionnaires</option>
                        </select>
                    </div>
                    <button type="submit" name="send_notification" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Envoyer
                    </button>
                </form>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Message</th>
                            <th>Type</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notifications as $notif): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($notif['titre']); ?></td>
                            <td><?php echo htmlspecialchars(substr($notif['message'], 0, 80)); ?>...</td>
                            <td><span class="status-badge <?php echo $notif['type']; ?>"><?php echo ucfirst($notif['type']); ?></span></td>
                            <td><?php echo formatDate($notif['date_creation']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

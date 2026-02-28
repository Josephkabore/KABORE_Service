<?php
require_once __DIR__ . '/../../config/functions.php';

$page_title = 'Gestion des utilisateurs';
redirectIfNotLoggedIn();
redirectIfNotAdmin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        $nom = sanitize($_POST['nom'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $telephone = sanitize($_POST['telephone'] ?? '');
        $role = sanitize($_POST['role'] ?? 'client');
        $mot_de_passe = password_hash('password123', PASSWORD_DEFAULT);
        
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $telephone, $mot_de_passe, $role]);
        
        $success = 'Utilisateur ajouté avec succès! (Mot de passe par défaut: password123)';
    }
    
    if (isset($_POST['toggle_status'])) {
        $id = (int)$_POST['user_id'];
        global $pdo;
        $stmt = $pdo->prepare("UPDATE utilisateurs SET statut = IF(statut='actif','bloque','actif') WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Statut mis à jour!';
    }
    
    if (isset($_POST['delete_user'])) {
        $id = (int)$_POST['user_id'];
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ? AND role != 'admin'");
        $stmt->execute([$id]);
        $success = 'Utilisateur supprimé!';
    }
}

$users = $pdo->query("SELECT * FROM utilisateurs ORDER BY date_creation DESC")->fetchAll();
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
                    <li><a href="<?php echo SITE_URL; ?>/admin/utilisateurs/" class="active"><i class="fas fa-users"></i> Utilisateurs</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/produits/"><i class="fas fa-box"></i> Produits</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/commandes/"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Gestion des utilisateurs</h1>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <div style="background: white; border-radius: var(--radius-lg); padding: 25px; margin-bottom: 25px; box-shadow: var(--shadow);">
                <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Ajouter un utilisateur</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom *</label>
                            <input type="text" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" name="telephone">
                        </div>
                        <div class="form-group">
                            <label>Rôle</label>
                            <select name="role">
                                <option value="client">Client</option>
                                <option value="gestionnaire">Gestionnaire</option>
                                <option value="admin">Administrateur</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="add_user" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Ajouter
                    </button>
                </form>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['nom']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['telephone'] ?? '-'); ?></td>
                            <td><span class="status-badge <?php echo $user['role']; ?>" style="background: var(--primary); color: white;"><?php echo ucfirst($user['role']); ?></span></td>
                            <td><span class="status-badge <?php echo $user['statut']; ?>"><?php echo ucfirst($user['statut']); ?></span></td>
                            <td class="actions">
                                <?php if ($user['role'] !== 'admin'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="toggle_status" class="edit" style="padding: 6px 12px; background: var(--warning); color: white; border: none; border-radius: var(--radius); cursor: pointer;">
                                        <i class="fas fa-toggle-<?php echo $user['statut'] === 'actif' ? 'on' : 'off'; ?>"></i>
                                    </button>
                                </form>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cet utilisateur?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="delete" style="padding: 6px 12px; background: var(--danger); color: white; border: none; border-radius: var(--radius); cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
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

<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Mon profil';
redirectIfNotLoggedIn();

$user = getUser();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $nom = sanitize($_POST['nom'] ?? '');
        $telephone = sanitize($_POST['telephone'] ?? '');
        
        if ($nom) {
            global $pdo;
            $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, telephone = ? WHERE id = ?");
            $stmt->execute([$nom, $telephone, $_SESSION['user_id']]);
            
            $_SESSION['user_nom'] = $nom;
            $user = getUser();
            $success = 'Profil mis à jour avec succès!';
        }
    }
    
    if (isset($_POST['change_password'])) {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if ($new_password && $new_password === $confirm_password && strlen($new_password) >= 6) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            global $pdo;
            $stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
            $stmt->execute([$hashed, $_SESSION['user_id']]);
            $success = 'Mot de passe modifié avec succès!';
        } else {
            $error = 'Les mots de passe ne correspondent pas ou sont trop courts.';
        }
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
                <a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php"><i class="fas fa-shopping-bag"></i> Commandes</a>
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
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/profil.php" class="active"><i class="fas fa-user"></i> Mon profil</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/utilisateur/commandes.php"><i class="fas fa-shopping-bag"></i> Mes commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Mon profil</h1>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <div style="background: white; border-radius: var(--radius-lg); padding: 25px; box-shadow: var(--shadow);">
                    <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Informations du compte</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: var(--light-gray);">
                            <small style="color: var(--text-light);">L'email ne peut pas être modifié</small>
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" name="telephone" value="<?php echo htmlspecialchars($user['telephone'] ?? ''); ?>">
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </form>
                </div>

                <div style="background: white; border-radius: var(--radius-lg); padding: 25px; box-shadow: var(--shadow);">
                    <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Changer le mot de passe</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label>Nouveau mot de passe</label>
                            <input type="password" name="new_password" minlength="6" required>
                        </div>
                        <div class="form-group">
                            <label>Confirmer le mot de passe</label>
                            <input type="password" name="confirm_password" minlength="6" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-lock"></i> Modifier le mot de passe
                        </button>
                    </form>
                </div>
            </div>

            <div style="background: white; border-radius: var(--radius-lg); padding: 25px; margin-top: 25px; box-shadow: var(--shadow);">
                <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Informations du compte</h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--radius);">
                        <i class="fas fa-user" style="font-size: 30px; color: var(--primary); margin-bottom: 10px;"></i>
                        <p><strong>Nom:</strong> <?php echo htmlspecialchars($user['nom']); ?></p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--radius);">
                        <i class="fas fa-envelope" style="font-size: 30px; color: var(--primary); margin-bottom: 10px;"></i>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--light-gray); border-radius: var(--radius);">
                        <i class="fas fa-calendar" style="font-size: 30px; color: var(--primary); margin-bottom: 10px;"></i>
                        <p><strong>Membre depuis:</strong> <?php echo formatDate($user['date_creation']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

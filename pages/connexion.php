<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Connexion';

if (isLoggedIn()) {
    if (isAdmin() || isGestionnaire()) {
        header('Location: ' . SITE_URL . '/admin/dashboard.php');
    } else {
        header('Location: ' . SITE_URL . '/utilisateur/dashboard.php');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    
    if ($email && $mot_de_passe) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            if ($user['statut'] === 'bloque') {
                $error = 'Votre compte a été bloqué. Veuillez contacter l\'administrateur.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                if (isAdmin() || isGestionnaire()) {
                    header('Location: ' . SITE_URL . '/admin/dashboard.php');
                } else {
                    header('Location: ' . SITE_URL . '/utilisateur/dashboard.php');
                }
                exit;
            }
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>Connexion</h1>
        <p>Accédez à votre compte</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>Connexion</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <a href="<?php echo SITE_URL; ?>" class="logo" style="justify-content: center; margin-bottom: 20px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary), var(--primary-light)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 24px;">K</div>
                </a>
                <h2>Connexion à votre compte</h2>
                <p>Entrez vos identifiants pour accéder à votre espace</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">Adresse Email *</label>
                    <input type="email" id="email" name="email" required autofocus>
                </div>
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe *</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Vous n'avez pas de compte? <a href="<?php echo SITE_URL; ?>/pages/inscription.php">Créer un compte</a></p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Inscription';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL);
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize($_POST['nom'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $telephone = sanitize($_POST['telephone'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirm_mot_de_passe = $_POST['confirm_mot_de_passe'] ?? '';
    
    if ($nom && $email && $mot_de_passe) {
        if ($mot_de_passe !== $confirm_mot_de_passe) {
            $error = 'Les mots de passe ne correspondent pas.';
        } elseif (strlen($mot_de_passe) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } else {
            global $pdo;
            
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Cette adresse email est déjà utilisée.';
            } else {
                $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role) VALUES (?, ?, ?, ?, 'client')");
                
                if ($stmt->execute([$nom, $email, $telephone, $hashed_password])) {
                    $success = 'Compte créé avec succès! Vous pouvez maintenant vous connecter.';
                } else {
                    $error = 'Une erreur est survenue lors de la création du compte.';
                }
            }
        }
    } else {
        $error = 'Veuillez remplir tous les champs obligatoires.';
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>Inscription</h1>
        <p>Créez votre compte</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>Inscription</li>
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
                <h2>Créer un compte</h2>
                <p>Rejoignez KABORE MultiTech Services</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <?php echo $success; ?>
                    <br>
                    <a href="<?php echo SITE_URL; ?>/pages/connexion.php" style="color: var(--primary); font-weight: 600;">Se connecter</a>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="nom">Nom complet *</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="email">Adresse Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="mot_de_passe">Mot de passe *</label>
                        <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label for="confirm_mot_de_passe">Confirmer le mot de passe *</label>
                        <input type="password" id="confirm_mot_de_passe" name="confirm_mot_de_passe" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    <i class="fas fa-user-plus"></i> Créer mon compte
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Vous avez déjà un compte? <a href="<?php echo SITE_URL; ?>/pages/connexion.php">Se connecter</a></p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


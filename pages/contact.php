<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Contact';
$message_sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = sanitize($_POST['nom'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $telephone = sanitize($_POST['telephone'] ?? '');
    $sujet = sanitize($_POST['sujet'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if ($nom && $email && $message) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO messages (nom, email, telephone, sujet, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $telephone, $sujet, $message]);
        $message_sent = true;
    }
}

$requested_service = isset($_GET['service']) ? sanitize($_GET['service']) : '';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>Contactez-nous</h1>
        <p>Nous sommes là pour répondre à vos questions</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>Contact</li>
        </ul>
    </div>
</div>

<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h3>Informations de Contact</h3>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Adresse</h4>
                        <p>Ouagadougou, Burkina Faso</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Téléphone</h4>
                        <p>+226 74 11 40 04</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>josephkabore886@gmail.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Heures d'ouverture</h4>
                        <p>Lundi - Samedi: 8h - 18h</p>
                    </div>
                </div>
                
                <div style="margin-top: 30px;">
                    <h4 style="margin-bottom: 15px; color: var(--primary-dark);">Suivez-nous</h4>
                    <div class="social-links" style="justify-content: flex-start;">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <?php if ($message_sent): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Message envoyé!</strong>
                        <p>Merci de nous avoir contacté. Nous vous répondrons dans les plus brefs délais.</p>
                    </div>
                </div>
                <?php endif; ?>
                
                <h3>Envoyez-nous un message</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom complet *</label>
                            <input type="text" id="nom" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone">
                        </div>
                        <div class="form-group">
                            <label for="sujet">Sujet</label>
                            <input type="text" id="sujet" name="sujet" value="<?php echo htmlspecialchars($requested_service); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Localisation</h2>
        </div>
        <div style="width: 100%; height: 400px; background: var(--light-gray); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center;">
            <div style="text-align: center; color: var(--text-light);">
                <i class="fas fa-map-marked-alt" style="font-size: 60px; margin-bottom: 20px; color: var(--primary);"></i>
                <p>Carte Google Maps - À intégrer</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


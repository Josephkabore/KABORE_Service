<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Nos Services';
$services = getServices();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>Nos Services</h1>
        <p>Des solutions complètes pour tous vos besoins</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>Services</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="services-grid">
            <?php foreach ($services as $index => $service): ?>
            <div class="service-card" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                <div class="service-icon"><i class="fas <?php echo $service['icon']; ?>"></i></div>
                <h3><?php echo htmlspecialchars($service['nom']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
                <?php if ($service['prix'] > 0): ?>
                <p style="margin-top: 15px; font-size: 18px; color: var(--primary); font-weight: 600;">
                    À partir de <?php echo formatPrice($service['prix']); ?>
                </p>
                <?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php?service=<?php echo urlencode($service['nom']); ?>" class="btn btn-primary" style="margin-top: 15px;">
                    Demander un devis
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Pourquoi Choisir KABORE MultiTech Services?</h2>
            <p>Nos avantages et engagements</p>
        </div>
        <div class="categories-grid">
            <div class="category-card">
                <div class="icon" style="background: linear-gradient(135deg, #38a169, #68d391);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Qualité Garantie</h3>
                <p>Tous nos produits et services sont garantis pour votre satisfaction totale</p>
            </div>
            <div class="category-card">
                <div class="icon" style="background: linear-gradient(135deg, #3182ce, #63b3ed);">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Livraison Rapide</h3>
                <p>Livraison rapide et fiable dans tout le Burkina Faso</p>
            </div>
            <div class="category-card">
                <div class="icon" style="background: linear-gradient(135deg, #ed8936, #f6ad55);">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Support 24/7</h3>
                <p>Notre équipe de support est disponible à tout moment pour vous aider</p>
            </div>
            <div class="category-card">
                <div class="icon" style="background: linear-gradient(135deg, #805ad5, #b794f4);">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3>Prix Compétitifs</h3>
                <p>Les meilleurs prix du marché pour des produits et services de qualité</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Prêt à démarrer votre projet?</h2>
        <p>Contactez-nous pour une consultation gratuite et recevez un devis personnalisé sous 24h.</p>
        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn">Demander un devis</a>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


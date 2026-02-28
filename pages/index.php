<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Accueil';
$categories = getCategories();
$products = getProducts(8);
$services = getServices();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Votre Partenaire en Technologie & Innovation</h1>
            <p>Découvrez nos smartphones, nos services de création de sites web, design et développement de logiciels. Tout ce dont vous avez besoin pour votre transformation digitale.</p>
            <div class="hero-buttons">
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php" class="btn btn-accent">Découvrir la boutique</a>
                <a href="<?php echo SITE_URL; ?>/pages/services.php" class="btn btn-outline" style="border-color: white; color: white;">Nos services</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Nos Catégories</h2>
            <p>Explorez notre large gamme de produits et services</p>
        </div>
        <div class="categories-grid">
            <div class="category-card">
                <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Smartphones</h3>
                <p>Les dernières générations de smartphones aux meilleurs prix</p>
            </div>
            <div class="category-card">
                <div class="icon"><i class="fas fa-laptop"></i></div>
                <h3>Ordinateurs</h3>
                <p>PC portables et fixes pour tous vos besoins</p>
            </div>
            <div class="category-card">
                <div class="icon"><i class="fas fa-headphones"></i></div>
                <h3>Accessoires</h3>
                <p>Tous les accessoires pour vos appareils</p>
            </div>
            <div class="category-card">
                <div class="icon"><i class="fas fa-globe"></i></div>
                <h3>Services Web</h3>
                <p>Création de sites et applications sur mesure</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Produits Phares</h2>
            <p>Découvrez notre sélection de produits populaires</p>
        </div>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo UPLOAD_URL . $product['image']; ?>" alt="<?php echo htmlspecialchars($product['nom']); ?>" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-product.jpg'">
                    <?php if ($product['stock'] > 0 && $product['stock'] < 5): ?>
                    <span class="product-badge">Stock faible</span>
                    <?php endif; ?>
                    <div class="product-actions">
                        <a href="<?php echo SITE_URL; ?>/pages/produit.php?id=<?php echo $product['id']; ?>" title="Voir détails"><i class="fas fa-eye"></i></a>
                        <a href="#" onclick="addToCart(<?php echo $product['id']; ?>); return false;" title="Ajouter au panier"><i class="fas fa-shopping-cart"></i></a>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($product['categorie_nom'] ?? 'Non catégorisé'); ?></span>
                    <h3 class="product-title"><a href="<?php echo SITE_URL; ?>/pages/produit.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['nom']); ?></a></h3>
                    <p class="product-price"><?php echo formatPrice($product['prix']); ?></p>
                    <div class="product-footer">
                        <span class="product-stock <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                            <?php echo $product['stock'] > 0 ? 'En stock (' . $product['stock'] . ')' : 'Rupture de stock'; ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="<?php echo SITE_URL; ?>/pages/boutique.php" class="btn btn-primary btn-lg">Voir tous les produits</a>
        </div>
    </div>
</section>

<section class="section services-section">
    <div class="container">
        <div class="section-title">
            <h2>Nos Services</h2>
            <p>Des solutions complètes pour votre transformation digitale</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-icon"><i class="fas <?php echo $service['icon']; ?>"></i></div>
                <h3><?php echo htmlspecialchars($service['nom']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline" style="margin-top: 15px;">Devis gratuit</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Prêt à démarrer votre projet?</h2>
        <p>Contactez-nous dès aujourd'hui pour une consultation gratuite et personnalisée.</p>
        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn">Nous contacter</a>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


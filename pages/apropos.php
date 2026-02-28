<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'À propos';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>À propos de nous</h1>
        <p>Découvrez qui nous sommes</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>À propos</li>
        </ul>
    </div>
</div>

<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <div style="width: 100%; height: 400px; background: linear-gradient(135deg, var(--primary), var(--primary-light)); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; color: white; font-size: 120px;">
                    <i class="fas fa-store"></i>
                </div>
            </div>
            <div class="about-content">
                <h2>KABORE MultiTech Services</h2>
                <p><strong>Votre Partner en Technologie & Innovation</strong></p>
                <p>KABORE MultiTech Services est une entreprise burkinabè spécialisée dans les technologies de l'information et de la communication. Nous proposons une large gamme de produits et services pour répondre à tous vos besoins numériques.</p>
                <p>Fondée avec la vision de démocratiser l'accès aux technologies au Burkina Faso, notre entreprise s'engage à fournir des solutions de qualité à des prix compétitifs.</p>
                
                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-award"></i>
                        <div>
                            <h4>Excellence</h4>
                            <p>Produits et services de qualité supérieure</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-users"></i>
                        <div>
                            <h4>Équipe Qualifiée</h4>
                            <p>Professionnels expérimentés à votre service</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-heart"></i>
                        <div>
                            <h4>Client D'abord</h4>
                            <p>Satisfaction client est notre priorité</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-rocket"></i>
                        <div>
                            <h4>Innovation</h4>
                            <p>Solutions modernes et performantes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Nos Activités</h2>
            <p>Ce que nous faisons</p>
        </div>
        <div class="categories-grid">
            <div class="category-card">
                <div class="icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Vente de Smartphones & Accessoires</h3>
                <p>Large choix de smartphones et d'accessoires des meilleures marques aux meilleurs prix</p>
            </div>
            <div class="category-card">
                <div class="icon"><i class="fas fa-globe"></i></div>
                <h3>Création de Sites Web</h3>
                <p>Sites web professionnels, responsive et optimisés pour les moteurs de recherche</p>
            </div>
            <div class="category-card">
                <div class="icon"><i class="fas fa-paint-brush"></i></div>
                <h3>Design & Publicité</h3>
                <p>Création de logos, affiches, cartes de visite et identités visuelles</p>
            </div>
            <div class="category-card">
                <div class="icon"><i class="fas fa-code"></i></div>
                <h3>Développement de Logiciels</h3>
                <p>Applications desktop et mobile sur mesure pour répondre à vos besoins spécifiques</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Nos Valeurs</h2>
            <p>Ce qui nous guide</p>
        </div>
        <div class="categories-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
            <div class="category-card" style="text-align: left;">
                <h3 style="color: var(--primary-dark); margin-bottom: 15px;"><i class="fas fa-star" style="color: var(--accent); margin-right: 10px;"></i> Qualité</h3>
                <p>Nous nous engageons à offrir des produits et services de la plus haute qualité à nos clients.</p>
            </div>
            <div class="category-card" style="text-align: left;">
                <h3 style="color: var(--primary-dark); margin-bottom: 15px;"><i class="fas fa-handshake" style="color: var(--accent); margin-right: 10px;"></i> Intégrité</h3>
                <p>Nous conduisons nos affaires avec honnêteté, transparence et respect de nos engagements.</p>
            </div>
            <div class="category-card" style="text-align: left;">
                <h3 style="color: var(--primary-dark); margin-bottom: 15px;"><i class="fas fa-lightbulb" style="color: var(--accent); margin-right: 10px;"></i> Innovation</h3>
                <p>Nous cherchons constamment à innover et à nous adapter aux nouvelles technologies.</p>
            </div>
            <div class="category-card" style="text-align: left;">
                <h3 style="color: var(--primary-dark); margin-bottom: 15px;"><i class="fas fa-users" style="color: var(--accent); margin-right: 10px;"></i> Service Client</h3>
                <p>La satisfaction de nos clients est au cœur de toutes nos actions.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Contactez-nous</h2>
        <p>Vous avez des questions? N'hésitez pas à nous contacter.</p>
        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn">Nous contacter</a>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


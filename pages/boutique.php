<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Boutique';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : null;

if ($search) {
    $products = getProducts(null, null);
    $products = array_filter($products, function($p) use ($search) {
        return stripos($p['nom'], $search) !== false || stripos($p['description'], $search) !== false;
    });
} else {
    $products = getProducts(null, $category_id);
}

$categories = getCategories();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>Notre Boutique</h1>
        <p>Découvrez notre sélection de produits technologiques</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>Boutique</li>
        </ul>
    </div>
</div>

<section class="section">
    <div class="container">
        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
            <aside style="width: 250px; flex-shrink: 0;">
                <div style="background: var(--white); border-radius: var(--radius-lg); padding: 25px; box-shadow: var(--shadow);">
                    <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Catégories</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 12px;">
                            <a href="<?php echo SITE_URL; ?>/pages/boutique.php" style="color: <?php echo !$category_id ? 'var(--primary)' : 'var(--text-dark)'; ?>; font-weight: <?php echo !$category_id ? '600' : '400'; ?>;">
                                Tous les produits
                            </a>
                        </li>
                        <?php foreach ($categories as $category): ?>
                        <li style="margin-bottom: 12px;">
                            <a href="<?php echo SITE_URL; ?>/pages/boutique.php?category=<?php echo $category['id']; ?>" style="color: <?php echo $category_id == $category['id'] ? 'var(--primary)' : 'var(--text-dark)'; ?>; font-weight: <?php echo $category_id == $category['id'] ? '600' : '400'; ?>;">
                                <?php echo htmlspecialchars($category['nom']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
            
            <div style="flex: 1;">
                <?php if ($search): ?>
                <div style="margin-bottom: 20px; padding: 15px; background: var(--white); border-radius: var(--radius);">
                    <strong>Résultat pour:</strong> "<?php echo htmlspecialchars($search); ?>" - <?php echo count($products); ?> produit(s) trouvé(s)
                    <a href="<?php echo SITE_URL; ?>/pages/boutique.php" style="float: right; color: var(--primary);">Voir tous</a>
                </div>
                <?php endif; ?>
                
                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>Aucun produit trouvé</h3>
                    <p>Essayez avec d'autres mots-clés ou parcourir les catégories</p>
                    <a href="<?php echo SITE_URL; ?>/pages/boutique.php" class="btn btn-primary">Voir tous les produits</a>
                </div>
                <?php else: ?>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


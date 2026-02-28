<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Détails du produit';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: ' . SITE_URL . '/pages/boutique.php');
    exit;
}

$product = getProductById($_GET['id']);

if (!$product) {
    header('Location: ' . SITE_URL . '/pages/boutique.php');
    exit;
}

$related_products = getProducts(4, $product['categorie_id']);
$related_products = array_filter($related_products, function($p) use ($product) {
    return $p['id'] != $product['id'];
});

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    addToCart($product['id'], $quantity);
    header('Location: ' . SITE_URL . '/pages/panier.php');
    exit;
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1><?php echo htmlspecialchars($product['nom']); ?></h1>
        <p>Détails du produit</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li><a href="<?php echo SITE_URL; ?>/pages/boutique.php">Boutique</a></li>
            <li><?php echo htmlspecialchars($product['nom']); ?></li>
        </ul>
    </div>
</div>

<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="<?php echo UPLOAD_URL . $product['image']; ?>" alt="<?php echo htmlspecialchars($product['nom']); ?>" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-product.jpg'">
            </div>
            <div class="product-detail-info">
                <span class="product-category" style="font-size: 14px; text-transform: uppercase;"><?php echo htmlspecialchars($product['categorie_nom'] ?? 'Non catégorisé'); ?></span>
                <h1><?php echo htmlspecialchars($product['nom']); ?></h1>
                <p class="product-detail-price"><?php echo formatPrice($product['prix']); ?></p>
                
                <p class="product-detail-desc"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                
                <div class="product-detail-meta">
                    <p><span>Catégorie:</span> <?php echo htmlspecialchars($product['categorie_nom'] ?? 'Non catégorisé'); ?></p>
                    <p><span>Vendeur:</span> <?php echo htmlspecialchars($product['vendeur_nom'] ?? 'KABORE MultiTech'); ?></p>
                    <p><span>Disponibilité:</span> 
                        <span class="product-stock <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                            <?php echo $product['stock'] > 0 ? 'En stock (' . $product['stock'] . ' disponibles)' : 'Rupture de stock'; ?>
                        </span>
                    </p>
                    <p><span>Date d'ajout:</span> <?php echo formatDate($product['date_ajout']); ?></p>
                </div>
                
                <?php if ($product['stock'] > 0): ?>
                <form method="POST">
                    <div class="quantity-selector">
                        <label>Quantité:</label>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-accent btn-lg" style="width: 100%;">
                        <i class="fas fa-shopping-cart"></i> Ajouter au panier
                    </button>
                </form>
                <?php else: ?>
                <button class="btn btn-danger btn-lg" disabled style="width: 100%; cursor: not-allowed;">
                    <i class="fas fa-times"></i> Produit indisponible
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($related_products)): ?>
<section class="section" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Produits Similaires</h2>
            <p>Vous aimerez peut-être aussi ces produits</p>
        </div>
        <div class="products-grid">
            <?php foreach (array_slice($related_products, 0, 4) as $related): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo UPLOAD_URL . $related['image']; ?>" alt="<?php echo htmlspecialchars($related['nom']); ?>" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-product.jpg'">
                    <div class="product-actions">
                        <a href="<?php echo SITE_URL; ?>/pages/produit.php?id=<?php echo $related['id']; ?>" title="Voir détails"><i class="fas fa-eye"></i></a>
                        <a href="#" onclick="addToCart(<?php echo $related['id']; ?>); return false;" title="Ajouter au panier"><i class="fas fa-shopping-cart"></i></a>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($related['categorie_nom'] ?? ''); ?></span>
                    <h3 class="product-title"><a href="<?php echo SITE_URL; ?>/pages/produit.php?id=<?php echo $related['id']; ?>"><?php echo htmlspecialchars($related['nom']); ?></a></h3>
                    <p class="product-price"><?php echo formatPrice($related['prix']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>


<?php
require_once __DIR__ . '/../config/functions.php';

$page_title = 'Panier';
$cart = getCart();
$cart_total = getCartTotal();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['passer_commande'])) {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/pages/connexion.php');
        exit;
    }
    
    $adresse = sanitize($_POST['adresse'] ?? '');
    $telephone = sanitize($_POST['telephone'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    
    $order_id = createOrder($_SESSION['user_id'], $adresse, $telephone, $notes);
    
    if ($order_id) {
        header('Location: ' . SITE_URL . '/utilisateur/commandes.php?success=' . $order_id);
        exit;
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<div class="page-banner">
    <div class="container">
        <h1>Mon Panier</h1>
        <p>Gérez vos produits</p>
    </div>
</div>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
            <li>Panier</li>
        </ul>
    </div>
</div>

<section class="cart-section">
    <div class="container">
        <?php if (empty($cart)): ?>
        <div class="empty-state">
            <i class="fas fa-shopping-cart"></i>
            <h3>Votre panier est vide</h3>
            <p>Découvrez nos produits et ajoutez-les à votre panier</p>
            <a href="<?php echo SITE_URL; ?>/pages/boutique.php" class="btn btn-primary">Voir la boutique</a>
        </div>
        <?php else: ?>
        <div class="cart-layout">
            <div>
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <img src="<?php echo UPLOAD_URL . $item['image']; ?>" alt="<?php echo htmlspecialchars($item['nom']); ?>" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-product.jpg'">
                                        <div>
                                            <strong><?php echo htmlspecialchars($item['nom']); ?></strong>
                                            <br>
                                            <small><?php echo htmlspecialchars($item['categorie_nom'] ?? ''); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="price"><?php echo formatPrice($item['prix']); ?></td>
                                <td>
                                    <div class="quantity">
                                        <input type="number" class="quantity-input" data-product-id="<?php echo $item['id']; ?>" value="<?php echo $item['quantite']; ?>" min="1" max="<?php echo $item['stock']; ?>" onchange="updateCartQuantity(<?php echo $item['id']; ?>, this.value)">
                                    </div>
                                </td>
                                <td class="total"><?php echo formatPrice($item['sous_total']); ?></td>
                                <td class="actions">
                                    <a href="#" onclick="removeFromCart(<?php echo $item['id']; ?>); return false;" title="Supprimer"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 20px;">
                    <a href="<?php echo SITE_URL; ?>/pages/boutique.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i>Continuer mes achats
                    </a>
                </div>
            </div>
            
            <div class="cart-summary">
                <h3>Résumé de la commande</h3>
                <div class="cart-summary-row">
                    <span>Sous-total</span>
                    <span><?php echo formatPrice($cart_total); ?></span>
                </div>
                <div class="cart-summary-row">
                    <span>Livraison</span>
                    <span>Gratuit</span>
                </div>
                <div class="cart-summary-row total">
                    <span>Total</span>
                    <span><?php echo formatPrice($cart_total); ?></span>
                </div>
                
                <?php if (isLoggedIn()): ?>
                <form method="POST" style="margin-top: 25px;">
                    <div class="form-group">
                        <label for="adresse">Adresse de livraison *</label>
                        <input type="text" id="adresse" name="adresse" required>
                    </div>
                    <div class="form-group">
                        <label for="telephone">Téléphone *</label>
                        <input type="tel" id="telephone" name="telephone" required>
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Instructions spéciales..."></textarea>
                    </div>
                    <button type="submit" name="passer_commande" class="btn btn-accent btn-lg" style="width: 100%;">
                        <i class="fas fa-check"></i> Passer la commande
                    </button>
                </form>
                <?php else: ?>
                <div style="margin-top: 25px; text-align: center;">
                    <p style="margin-bottom: 15px; color: var(--text-light);">Veuillez vous connecter pour passer la commande</p>
                    <a href="<?php echo SITE_URL; ?>/pages/connexion.php" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                    <p style="margin-top: 15px; color: var(--text-light);">Pas encore de compte? <a href="<?php echo SITE_URL; ?>/pages/inscription.php" style="color: var(--primary);">Créer un compte</a></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>


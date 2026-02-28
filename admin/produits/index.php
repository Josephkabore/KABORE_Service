<?php
require_once __DIR__ . '/../../config/functions.php';

$page_title = 'Gestion des produits';
redirectIfNotLoggedIn();
if (!isAdmin() && !isGestionnaire()) {
    header('Location: ' . SITE_URL);
    exit;
}

$categories = getCategories();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $nom = sanitize($_POST['nom'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $prix = (float)$_POST['prix'];
        $categorie_id = (int)$_POST['categorie_id'];
        $stock = (int)$_POST['stock'];
        
        $image = 'default-product.jpg';
        if (isset($_FILES['image']) && $_FILES['image']['name']) {
            $image = uploadImage($_FILES['image'], 'product_');
        }
        
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO produits (nom, description, prix, image, categorie_id, stock, id_vendeur) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $description, $prix, $image, $categorie_id, $stock, $_SESSION['user_id']]);
        
        createNotification('Nouveau produit', 'Le produit "' . $nom . '" a été ajouté.', 'produit', 'all');
        
        $success = 'Produit ajouté avec succès!';
    }
    
    if (isset($_POST['delete_product'])) {
        $id = (int)$_POST['product_id'];
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
        $stmt->execute([$id]);
        $success = 'Produit supprimé avec succès!';
    }
}

$products = getProducts();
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
        .admin-header { background: var(--primary-dark); color: white; padding: 15px 0; }
        .admin-header .container { display: flex; justify-content: space-between; align-items: center; }
        .admin-header a { color: white; }
        .sidebar { background: var(--primary-dark); min-height: calc(100vh - 70px); padding: 30px 0; }
        .sidebar a { color: rgba(255,255,255,0.8); display: block; padding: 12px 20px; transition: var(--transition); }
        .sidebar a:hover, .sidebar a.active { background: var(--primary); color: white; }
    </style>
</head>
<body style="background: var(--light-gray); margin: 0;">
    <header class="admin-header">
        <div class="container">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" style="font-size: 22px; font-weight: bold; color: white;">KABORE <span style="color: var(--accent);">MultiTech</span> Admin</a>
            <nav style="display: flex; gap: 20px;">
                <a href="<?php echo SITE_URL; ?>/pages/boutique.php" target="_blank"><i class="fas fa-external-link-alt"></i> Site</a>
                <a href="<?php echo SITE_URL; ?>/pages/deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </nav>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div style="padding: 0 15px;">
                <h3 style="color: rgba(255,255,255,0.6); font-size: 12px; text-transform: uppercase; margin-bottom: 15px;">Menu</h3>
                <ul style="list-style: none;">
                    <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <?php if (isAdmin()): ?>
                    <li><a href="<?php echo SITE_URL; ?>/admin/utilisateurs/"><i class="fas fa-users"></i> Utilisateurs</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo SITE_URL; ?>/admin/produits/" class="active"><i class="fas fa-box"></i> Produits</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/commandes/"><i class="fas fa-shopping-cart"></i> Commandes</a></li>
                </ul>
            </div>
        </aside>

        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1>Gestion des produits</h1>
            </div>

            <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>

            <div style="background: white; border-radius: var(--radius-lg); padding: 25px; margin-bottom: 25px; box-shadow: var(--shadow);">
                <h3 style="color: var(--primary-dark); margin-bottom: 20px;">Ajouter un produit</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom du produit *</label>
                            <input type="text" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label>Prix (CFA) *</label>
                            <input type="number" name="prix" step="0.01" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Catégorie</label>
                            <select name="categorie_id">
                                <option value="">Sélectionner</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nom']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Stock *</label>
                            <input type="number" name="stock" value="0" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <button type="submit" name="add_product" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Ajouter le produit
                    </button>
                </form>
            </div>

            <div class="data-table">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><img src="<?php echo UPLOAD_URL . $product['image']; ?>" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius);" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-product.jpg'"></td>
                            <td><?php echo htmlspecialchars($product['nom']); ?></td>
                            <td><?php echo htmlspecialchars($product['categorie_nom'] ?? '-'); ?></td>
                            <td><?php echo formatPrice($product['prix']); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td class="actions">
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer ce produit?');">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="delete_product" class="delete" style="padding: 6px 12px; background: var(--danger); color: white; border: none; border-radius: var(--radius); cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

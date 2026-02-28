<?php
require_once __DIR__ . '/config/db.php';

$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE email = ?");
    $stmt->execute([$hashed_password, 'admin@kabore-multitech.com']);
    
    echo "<div style='padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; color: #155724;'>";
    echo "<h3>✅ Mot de passe admin réinitialisé avec succès</h3>";
    echo "<p><strong>Email :</strong> admin@kabore-multitech.com</p>";
    echo "<p><strong>Mot de passe :</strong> admin123</p>";
    echo "<p><a href='/kKABORE_Services/pages/connexion.php' style='color: #155724; text-decoration: underline;'>Aller à la page de connexion</a></p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; color: #721c24;'>";
    echo "<h3>❌ Erreur</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>

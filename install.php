<?php
require_once 'config/db.php';

echo "<h2>Installation du compte Admin</h2>";

$password = password_hash('admin123', PASSWORD_DEFAULT);

try {
    $pdo->exec("DELETE FROM utilisateurs WHERE email = 'admin@kabore-multitech.com'");
    
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe, role, statut) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute(['Administrateur', 'admin@kabore-multitech.com', '+226 70 00 00 01', $password, 'admin', 'actif']);
    
    echo "<p style='color: green;'>✓ Admin créé avec succès!</p>";
    echo "<p>Email: admin@kabore-multitech.com</p>";
    echo "<p>Mot de passe: admin123</p>";
    echo "<p><a href='pages/connexion.php'>Aller à la page de connexion</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}

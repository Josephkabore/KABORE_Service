<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

echo "<h1>Diagnostic du Système</h1>";

echo "<h2>1. État de la Connexion</h2>";
try {
    $result = $pdo->query("SELECT 1");
    echo "<p style='color: green;'>✅ Connexion à la base de données : OK</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Connexion échouée : " . $e->getMessage() . "</p>";
}

echo "<h2>2. Tables de la Base de Données</h2>";
try {
    $tables = ['utilisateurs', 'produits', 'commandes', 'categories', 'services', 'notifications', 'notification_utilisateur'];
    foreach ($tables as $table) {
        $result = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $count = $result->fetch()['count'];
        echo "<p>✅ Table <strong>$table</strong> : $count enregistrements</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>3. Fonctions Disponibles</h2>";
$functions = ['getStats', 'getUser', 'getUserNotifications', 'isLoggedIn', 'isAdmin'];
foreach ($functions as $func) {
    if (function_exists($func)) {
        echo "<p>✅ Fonction <strong>$func</strong> existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Fonction <strong>$func</strong> manquante</p>";
    }
}

echo "<h2>4. Variables de Session</h2>";
if (isset($_SESSION['user_id'])) {
    echo "<p>✅ user_id : " . $_SESSION['user_id'] . "</p>";
    echo "<p>✅ user_nom : " . $_SESSION['user_nom'] . "</p>";
    echo "<p>✅ user_role : " . $_SESSION['user_role'] . "</p>";
} else {
    echo "<p style='color: red;'>❌ Utilisateur non connecté</p>";
}

echo "<h2>5. Test de getStats()</h2>";
try {
    $stats = getStats();
    echo "<pre>" . print_r($stats, true) . "</pre>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>6. Erreurs PHP</h2>";
if (ini_get('display_errors')) {
    echo "<p style='color: green;'>✅ Affichage des erreurs activated</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Affichage des erreurs désactivé</p>";
}
?>

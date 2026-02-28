<?php
session_start();
session_destroy();
header('Location: http://localhost/kKABORE_Services/pages/connexion.php');
exit;

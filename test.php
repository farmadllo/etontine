<?php
require_once 'config/db.php';

if (isset($pdo)) {
    echo "<h1 style='color: green; font-family: sans-serif;'>🎉 Bravo ! La connexion à la base de données e-Tontine fonctionne parfaitement !</h1>";
} else {
    echo "<h1 style='color: red; font-family: sans-serif;'>❌ Erreur : La connexion n'est pas établie.</h1>";
}
?>
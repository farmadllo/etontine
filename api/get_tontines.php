<?php
header('Content-Type: application/json');
session_start();

// SÉCURITÉ : On vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé.']);
    exit;
}

require_once '../config/db.php';

try {
    $user_id = intval($_SESSION['user_id']);

    // Requête optimisée : On récupère les tontines, 'deja_rejoint' ET l'état 'deja_cotise' (1 ou 0) pour le mois en cours
    $stmt = $pdo->prepare("
        SELECT t.*, 
               (SELECT COUNT(*) FROM tontine_membres tm WHERE tm.tontine_id = t.id AND tm.user_id = ?) AS deja_rejoint,
               (SELECT COUNT(*) FROM transactions tr 
                WHERE tr.tontine_id = t.id 
                  AND tr.user_id = ? 
                  AND tr.statut IN ('en attente', 'valide')
                  AND DATE_FORMAT(tr.date_transaction, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')
               ) AS deja_cotise
        FROM tontines t 
        ORDER BY t.id DESC
    ");
    
    // 🔥 ATTENTION : On passe le $user_id DEUX fois dans le tableau car il y a désormais deux points d'interrogation (?) dans la requête SQL ci-dessus.
    $stmt->execute([$user_id, $user_id]);
    
    // Récupération des résultats au propre sous forme de tableau associatif
    $tontines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'tontines' => $tontines]);

} catch (PDOException $e) {
    // Il est préférable d'afficher l'erreur SQL en développement pour comprendre si une table a un problème
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération des données : ' . $e->getMessage()]);
}
?>
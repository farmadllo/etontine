<?php
session_start();
header("Content-Type: application/json");

// SÉCURITÉ : Seul l'admin a le droit de voir ça
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(["success" => false, "message" => "Accès non autorisé."]);
    exit;
}

require_once "../config/db.php"; 

try {
    // 🛠️ Correction : On utilise 'ton.titre' car la colonne 'nom' n'existe pas dans ta table tontines
    $sql = "
        SELECT 
            t.id AS transaction_id, 
            t.montant, 
            t.statut,
            u.nom AS membre_nom, 
            ton.titre AS tontine_nom 
        FROM transactions t
        JOIN users u ON t.user_id = u.id
        JOIN tontines ton ON t.tontine_id = ton.id
        WHERE t.statut = 'en_attente'
        ORDER BY t.id DESC
    ";
    
    $stmt = $pdo->query($sql);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "transactions" => $transactions]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur SQL : " . $e->getMessage()]);
}
?>
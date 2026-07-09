<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé.']);
    exit;
}

require_once '../config/db.php';
$user_id = intval($_SESSION['user_id']);

try {
    // Correction de l'ORDER BY : on trie par t.id au lieu de t.date_creation
    $sql = "
        SELECT 
            t.id, 
            t.titre, 
            t.montant_cotisation, 
            t.frequence, 
            t.statut,
            (SELECT u.nom 
             FROM tontine_beneficiaires tb 
             JOIN users u ON tb.user_id = u.id 
             WHERE tb.tontine_id = t.id 
             ORDER BY tb.date_attribution DESC 
             LIMIT 1) AS dernier_gagnant
        FROM tontines t
        JOIN tontine_membres tm ON t.id = tm.tontine_id
        WHERE tm.user_id = ?
        ORDER BY t.id DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $tontines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $tontines
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Erreur SQL : ' . $e->getMessage()
    ]);
}
?>
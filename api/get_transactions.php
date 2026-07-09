<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé.']);
    exit;
}

require_once '../config/db.php';
$user_id = $_SESSION['user_id'];

try {
    // Requête alignée avec le JavaScript (tontine_nom)
    $stmt = $pdo->prepare("
        SELECT t.id, t.montant, t.type_transaction, t.statut, t.date_transaction, ton.titre as tontine_nom
        FROM transactions t
        JOIN tontines ton ON t.tontine_id = ton.id
        WHERE t.user_id = ?
        ORDER BY t.date_transaction DESC
    ");
    $stmt->execute([$user_id]);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retourne la clé 'transactions' attendue par le dashboard
    echo json_encode([
        'success' => true,
        'transactions' => $transactions
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération des transactions : ' . $e->getMessage()]);
}
?>
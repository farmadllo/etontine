<?php
header('Content-Type: application/json');
session_start();

// SÉCURITÉ 1 : On vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé. Veuillez vous connecter.']);
    exit;
}

// SÉCURITÉ 2 : Seul l'admin a le droit de valider ou refuser des transactions
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Accès interdit. Droits insuffisants.']);
    exit;
}

require_once '../config/db.php';

// Récupération des données envoyées en JSON par le JavaScript
$input = json_decode(file_get_contents('php://input'), true);

$transaction_id = isset($input['transaction_id']) ? intval($input['transaction_id']) : 0;
$action = isset($input['action']) ? trim($input['action']) : '';

if ($transaction_id <= 0 || !in_array($action, ['valider', 'refuser'])) {
    echo json_encode(['success' => false, 'message' => 'Données invalides ou incomplètes.']);
    exit;
}

try {
    // On mappe l'action reçue avec le statut correspondant en Base de Données
    $nouveau_statut = ($action === 'valider') ? 'valide' : 'refuse';

    // Mise à jour du statut de la transaction (Adapte le nom de la table 'transactions' si nécessaire)
    $stmt = $pdo->prepare("UPDATE transactions SET statut = ? WHERE id = ?");
    $stmt->execute([$nouveau_statut, $transaction_id]);

    if ($stmt->rowCount() > 0) {
        $message = ($action === 'valider') ? 'La cotisation a été validée avec succès !' : 'La cotisation a été refusée.';
        echo json_encode(['success' => true, 'message' => $message]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune transaction trouvée ou aucun changement effectué.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur SQL lors du traitement : ' . $e->getMessage()]);
}
?>
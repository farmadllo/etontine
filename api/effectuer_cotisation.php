<?php
header('Content-Type: application/json');
session_start();

// SÉCURITÉ : Vérification de la connexion
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté pour cotiser.']);
    exit;
}

require_once '../config/db.php';

// Récupération des données envoyées par le JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['tontine_id']) && isset($data['montant'])) {
    $tontine_id = intval($data['tontine_id']);
    $montant = floatval($data['montant']);
    $user_id = $_SESSION['user_id'];

    try {
        // Enregistrement du paiement avec le statut 'en_attente' (Sécurisé !)
        $stmt = $pdo->prepare("
            INSERT INTO transactions (user_id, tontine_id, montant, type_transaction, statut) 
            VALUES (?, ?, ?, 'versement', 'en_attente')
        ");
        $stmt->execute([$user_id, $tontine_id, $montant]);

        echo json_encode([
            'success' => true, 
            'message' => 'Votre cotisation de ' . number_format($montant, 0, ',', ' ') . ' FCFA a été soumise. Elle est en attente de validation par l\'administrateur !'
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement de la transaction.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Données de paiement incomplètes.']);
}
?>
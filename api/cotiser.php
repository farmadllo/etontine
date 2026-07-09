<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté.']);
    exit;
}

require_once '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['tontine_id']) && isset($data['montant'])) {
    $tontine_id = intval($data['tontine_id']);
    $montant = floatval($data['montant']);
    $user_id = intval($_SESSION['user_id']);

    try {
        // Vérification : Le membre fait-il bien partie de cette tontine ?
        $checkMembre = $pdo->prepare("SELECT id FROM tontine_membres WHERE tontine_id = ? AND user_id = ?");
        $checkMembre->execute([$tontine_id, $user_id]);
        
        if (!$checkMembre->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Vous devez d\'abord rejoindre cette tontine avant de cotiser.']);
            exit;
        }

        // Insertion du paiement avec le statut 'en_attente' (synchronisé avec l'admin)
        $stmt = $pdo->prepare("
            INSERT INTO transactions (tontine_id, user_id, montant, type_transaction, date_transaction, statut) 
            VALUES (?, ?, ?, 'versement', NOW(), 'en_attente')
        ");
        $stmt->execute([$tontine_id, $user_id, $montant]);

        echo json_encode([
            'success' => true, 
            'message' => 'Votre demande de cotisation de ' . number_format($montant, 0, ',', ' ') . ' FCFA a été envoyée avec succès à l\'admin ! 🎉'
        ]);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur technique : ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Données manquantes (tontine_id ou montant).']);
}
?>
<?php
header('Content-Type: application/json');
session_start();

// SÉCURITÉ : Vérification de la connexion
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vous devez être connecté.']);
    exit;
}

require_once '../config/db.php';

// Récupération des données JSON envoyées par le JS
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['tontine_id'])) {
    $tontine_id = intval($data['tontine_id']);
    $user_id = intval($_SESSION['user_id']);

    try {
        // 1. VÉRIFICATION : Est-ce que l'utilisateur est déjà inscrit dans cette tontine ?
        $check = $pdo->prepare("SELECT id FROM tontine_membres WHERE tontine_id = ? AND user_id = ?");
        $check->execute([$tontine_id, $user_id]);
        
        if ($check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Vous êtes déjà membre de cette tontine !']);
            exit;
        }

        // 2. INSCRIPTION : On ajoute le membre dans la table d'association (sans date_inscription)
        $stmt = $pdo->prepare("INSERT INTO tontine_membres (tontine_id, user_id) VALUES (?, ?)");
        $stmt->execute([$tontine_id, $user_id]);

        echo json_encode(['success' => true, 'message' => 'Félicitations ! Vous avez rejoint ce groupe de tontine avec succès. 🎉']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur technique lors de l\'inscription : ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Données manquantes : tontine_id introuvable.']);
}
?>
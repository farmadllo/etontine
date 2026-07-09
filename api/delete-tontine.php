<?php
session_start();
header("Content-Type: application/json");

// Restriction stricte de sécurité : Seul l'administrateur a le droit de destruction
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(["success" => false, "message" => "Accès non autorisé."]);
    exit;
}

// Inclusion de ton fichier de configuration PDO
require_once "../config/db.php"; 

$data = json_decode(file_get_contents("php://input"), true);
$tontine_id = $data['tontine_id'] ?? null;

if (!$tontine_id) {
    echo json_encode(["success" => false, "message" => "Identifiant de tontine manquant."]);
    exit;
}

try {
    // Étape A : Nettoyer l'historique financier lié pour éviter les conflits de clé étrangère
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE tontine_id = ?");
    $stmt->execute([$tontine_id]);

    // Étape B : Supprimer les liaisons de membres pour cette tontine (Table corrigée !)
    $nom_table_liaison = "tontine_membres"; 
    
    $stmt = $pdo->prepare("DELETE FROM {$nom_table_liaison} WHERE tontine_id = ?");
    $stmt->execute([$tontine_id]);

    // Étape C : Supprimer définitivement la tontine cible
    $stmt = $pdo->prepare("DELETE FROM tontines WHERE id = ?");
    $stmt->execute([$tontine_id]);

    echo json_encode(["success" => true, "message" => "La tontine a été supprimée proprement ainsi que toutes ses données liées !"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur SQL en base de données : " . $e->getMessage()]);
}
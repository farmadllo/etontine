<?php
// On spécifie que ce script répondra toujours au format JSON (pratique pour JavaScript)
header('Content-Type: application/json');
session_start();

// SÉCURITÉ : On vérifie si l'utilisateur est bien connecté avant d'autoriser la création
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session expirée ou non autorisée.']);
    exit;
}

// On inclut la connexion à la base de données (Note le ../ car on est dans le sous-dossier api)
require_once '../config/db.php';

// On récupère les données brutes envoyées par le JavaScript (Fetch)
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    // Nettoyage et sécurisation des données reçues
    $titre = strip_tags(trim($data['titre']));
    $montant = floatval($data['montant']);
    $frequence = $data['frequence'];
    $date_debut = $data['date_debut'];
    $creator_id = $_SESSION['user_id'];

    // Validation rapide des champs
    if (!empty($titre) && $montant > 0 && !empty($date_debut)) {
        try {
            // Préparation de la requête pour éviter les injections SQL
            $stmt = $pdo->prepare("INSERT INTO tontines (titre, montant_cotisation, frequence, date_debut, created_by) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$titre, $montant, $frequence, $date_debut, $creator_id]);

            // Si tout fonctionne, on renvoie une réponse positive au JS
            echo json_encode(['success' => true, 'message' => 'Félicitations, la tontine a été créée avec succès !']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur technique lors de l\'enregistrement en base de données.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs correctement.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Aucune donnée n\'a été reçue par le serveur.']);
}
?>
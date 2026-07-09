<?php
header('Content-Type: application/json');
session_start();

// SÉCURITÉ : On vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé.']);
    exit;
}

require_once '../config/db.php';
$user_id = intval($_SESSION['user_id']);
$role = $_SESSION['user_role'] ?? 'membre';

try {
    // 1. Calculer le Total Épargné global sur la plateforme (Toutes les cotisations validées)
    $stmt1 = $pdo->query("SELECT SUM(montant) as total_global FROM transactions WHERE statut = 'valide'");
    $res1 = $stmt1->fetch(PDO::FETCH_ASSOC);
    $total_global = $res1['total_global'] ?? 0;

    // Initialisation des variables spécifiques au rôle
    $mes_cotisations = 0;
    $attente_validation = 0;
    $groupes_actifs = 0;

    if ($role === 'admin') {
        // Pour l'Admin : On compte combien de transactions attendent d'être validées
        $stmt2 = $pdo->query("SELECT COUNT(*) as total_attente FROM transactions WHERE statut = 'en_attente'");
        $res2 = $stmt2->fetch(PDO::FETCH_ASSOC);
        $attente_validation = $res2['total_attente'] ?? 0;

        // Pour l'Admin : Nombre total de tontines créées sur la plateforme
        $stmt3 = $pdo->query("SELECT COUNT(*) as total_groupes FROM tontines");
        $res3 = $stmt3->fetch(PDO::FETCH_ASSOC);
        $groupes_actifs = $res3['total_groupes'] ?? 0;
    } else {
        // Pour le Membre : Montant total de SES cotisations validées par l'admin
        $stmt2 = $pdo->prepare("SELECT SUM(montant) as mes_cotisations FROM transactions WHERE user_id = ? AND statut = 'valide'");
        $stmt2->execute([$user_id]);
        $res2 = $stmt2->fetch(PDO::FETCH_ASSOC);
        $mes_cotisations = $res2['mes_cotisations'] ?? 0;

        // Pour le Membre : Nombre de groupes de tontine auxquels il est inscrit
        $stmt3 = $pdo->prepare("SELECT COUNT(*) as mes_groupes FROM tontine_membres WHERE user_id = ?");
        $stmt3->execute([$user_id]);
        $res3 = $stmt3->fetch(PDO::FETCH_ASSOC);
        $groupes_actifs = $res3['mes_groupes'] ?? 0;
    }

    echo json_encode([
        'success' => true,
        'stats' => [
            'total_global' => floatval($total_global),
            'mes_cotisations' => floatval($mes_cotisations),
            'attente_validation' => intval($attente_validation),
            'groupes_actifs' => intval($groupes_actifs)
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de calcul des statistiques : ' . $e->getMessage()]);
}
?>
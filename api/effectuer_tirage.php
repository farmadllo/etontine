<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé.']);
    exit;
}

require_once '../config/db.php';

// Récupérer les données envoyées par l'application
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['tontine_id'])) {
    echo json_encode(['success' => false, 'message' => 'Identifiant de la tontine manquant.']);
    exit;
}

$tontine_id = intval($data['tontine_id']);

try {
    $pdo->beginTransaction();

    // 1. Calculer le montant total actuel de la cagnotte (somme des transactions complétées ou valides)
    $stmtCagnotte = $pdo->prepare("
        SELECT SUM(montant) AS total_cagnotte 
        FROM transactions 
        WHERE tontine_id = ? AND (statut = 'complete' OR statut = 'valide')
    ");
    $stmtCagnotte->execute([$tontine_id]);
    $cagnotteRes = $stmtCagnotte->fetch(PDO::FETCH_ASSOC);
    $montant_cagnotte = isset($cagnotteRes['total_cagnotte']) ? floatval($cagnotteRes['total_cagnotte']) : 0;

    if ($montant_cagnotte <= 0) {
        echo json_encode(['success' => false, 'message' => 'La cagnotte est vide. Aucun versement actif n\'a été détecté pour ce groupe.']);
        $pdo->rollBack();
        exit;
    }

    // 2. Trouver les participants de cette tontine qui n'ont PAS encore été bénéficiaires
    $stmtMembres = $pdo->prepare("
        SELECT tm.user_id, u.nom 
        FROM tontine_membres tm
        JOIN users u ON tm.user_id = u.id
        WHERE tm.tontine_id = ? 
          AND tm.user_id NOT IN (
              SELECT user_id FROM tontine_beneficiaires WHERE tontine_id = ?
          )
    ");
    $stmtMembres->execute([$tontine_id, $tontine_id]);
    $membresEligibles = $stmtMembres->fetchAll(PDO::FETCH_ASSOC);

    // Si tout le monde a déjà bénéficié, le cycle est fini
    if (empty($membresEligibles)) {
        echo json_encode(['success' => false, 'message' => 'Tous les membres de ce groupe ont déjà bénéficié de la cagnotte pour ce cycle.']);
        $pdo->rollBack();
        exit;
    }

    // 3. Tirage au sort de manière aléatoire parmi les membres éligibles
    $indexGagnant = array_rand($membresEligibles);
    $gagnant = $membresEligibles[$indexGagnant];
    $gagnant_user_id = $gagnant['user_id'];
    $gagnant_nom = $gagnant['nom'];

    // 4. Insérer le gagnant dans la table des bénéficiaires
    $stmtInsert = $pdo->prepare("
        INSERT INTO tontine_beneficiaires (tontine_id, user_id, montant_cagnotte) 
        VALUES (?, ?, ?)
    ");
    $stmtInsert->execute([$tontine_id, $gagnant_user_id, $montant_cagnotte]);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => "Le tirage a désigné : $gagnant_nom !",
        'gagnant' => $gagnant_nom,
        'montant' => $montant_cagnotte
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Erreur système lors du tirage au sort : ' . $e->getMessage()]);
}
?>
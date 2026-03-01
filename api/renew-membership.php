<?php
/**
 * API pour renouveler l'abonnement d'un membre
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../includes/functions.php';

// Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Méthode non autorisée'], 405);
}

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['member_id']) || !is_numeric($input['member_id'])) {
    jsonResponse(['success' => false, 'message' => 'ID membre invalide'], 400);
}

$memberId = (int)$input['member_id'];

try {
    // Vérifier que le membre existe
    $member = getMemberById($pdo, $memberId);
    if (!$member) {
        jsonResponse(['success' => false, 'message' => 'Membre non trouvé'], 404);
    }
    
    // Renouveler l'abonnement
    if (renewMembership($pdo, $memberId)) {
        jsonResponse([
            'success' => true, 
            'message' => 'Abonnement renouvelé avec succès',
            'new_end_date' => date('Y-m-d', strtotime($member['date_fin'] . ' +1 month'))
        ]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Erreur lors du renouvellement'], 500);
    }
    
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
}
?>

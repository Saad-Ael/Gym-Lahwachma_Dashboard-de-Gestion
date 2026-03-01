<?php
/**
 * API pour la recherche de membres
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../includes/functions.php';

// Récupérer le terme de recherche
$query = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';

if (strlen($query) < 2) {
    jsonResponse([]);
}

try {
    $members = getAllMembers($pdo, $query);
    
    // Formater les résultats pour l'affichage
    $results = array_map(function($member) {
        $today = new DateTime();
        $endDate = new DateTime($member['date_fin']);
        $diff = $today->diff($endDate);
        $daysLeft = $diff->days;
        
        return [
            'id' => $member['id'],
            'prenom' => $member['prenom'],
            'nom' => $member['nom'],
            'cin' => $member['cin'],
            'contact' => $member['contact'],
            'montant' => $member['montant'],
            'date_fin' => $member['date_fin'],
            'status' => $endDate < $today ? 'overdue' : ($daysLeft <= 7 ? 'warning' : 'active')
        ];
    }, $members);
    
    jsonResponse($results);
    
} catch (Exception $e) {
    jsonResponse(['error' => 'Erreur lors de la recherche: ' . $e->getMessage()], 500);
}
?>

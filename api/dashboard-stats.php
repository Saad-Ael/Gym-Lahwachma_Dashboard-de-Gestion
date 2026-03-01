<?php
/**
 * API pour les statistiques du dashboard
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';
require_once '../includes/functions.php';

try {
    $stats = getDashboardStats($pdo);
    jsonResponse($stats);
    
} catch (Exception $e) {
    jsonResponse(['error' => 'Erreur lors du chargement des statistiques: ' . $e->getMessage()], 500);
}
?>

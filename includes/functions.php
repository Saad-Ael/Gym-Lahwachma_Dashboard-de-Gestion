<?php
/**
 * Fonctions utilitaires pour Gym Lahwachma
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Obtenir les statistiques du dashboard
 */
function getDashboardStats($pdo) {
    $stats = [];
    
    // Total des membres actifs
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM members WHERE date_fin >= CURDATE()");
    $stats['total_members'] = $stmt->fetch()['total'];
    
    // Renouvellements demain
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM members WHERE date_fin = DATE_ADD(CURDATE(), INTERVAL 1 DAY)");
    $stats['renewals_tomorrow'] = $stmt->fetch()['total'];
    
    // Expirent aujourd'hui
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM members WHERE date_fin = CURDATE()");
    $stats['expiring_today'] = $stmt->fetch()['total'];
    
    // Revenus du mois
    $stmt = $pdo->query("SELECT SUM(montant) as total FROM payments WHERE MONTH(date_paiement) = MONTH(CURDATE()) AND YEAR(date_paiement) = YEAR(CURDATE())");
    $result = $stmt->fetch();
    $stats['monthly_revenue'] = $result['total'] ?? 0;
    
    return $stats;
}

/**
 * Obtenir les renouvellements à venir
 */
function getUpcomingRenewals($pdo, $days = 7) {
    $stmt = $pdo->prepare("
        SELECT *, DATEDIFF(date_fin, CURDATE()) as days_left 
        FROM members 
        WHERE date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
        ORDER BY date_fin ASC
    ");
    $stmt->execute([$days]);
    return $stmt->fetchAll();
}

/**
 * Obtenir les membres expirant aujourd'hui
 */
function getExpiringToday($pdo) {
    $stmt = $pdo->query("
        SELECT * FROM members 
        WHERE date_fin = CURDATE()
        ORDER BY nom, prenom
    ");
    return $stmt->fetchAll();
}

/**
 * Obtenir tous les membres avec recherche
 */
function getAllMembers($pdo, $search = '') {
    if (empty($search)) {
        $stmt = $pdo->query("
            SELECT * FROM members 
            ORDER BY nom, prenom
        ");
    } else {
        $stmt = $pdo->prepare("
            SELECT * FROM members 
            WHERE nom LIKE ? OR prenom LIKE ? OR cin LIKE ?
            ORDER BY nom, prenom
        ");
        $searchTerm = "%$search%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    }
    return $stmt->fetchAll();
}

/**
 * Obtenir un membre par ID
 */
function getMemberById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Ajouter un nouveau membre
 */
function addMember($pdo, $data) {
    $stmt = $pdo->prepare("
        INSERT INTO members (prenom, nom, cin, montant, contact, date_debut, date_fin) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $data['prenom'],
        $data['nom'],
        $data['cin'],
        $data['montant'],
        $data['contact'],
        $data['date_debut'],
        $data['date_fin']
    ]);
}

/**
 * Renouveler l'abonnement d'un membre
 */
function renewMembership($pdo, $memberId) {
    try {
        $pdo->beginTransaction();
        
        // Obtenir les informations du membre
        $member = getMemberById($pdo, $memberId);
        if (!$member) {
            $pdo->rollBack();
            return false;
        }
        
        // Calculer la nouvelle date de fin (1 mois de plus)
        $newEndDate = date('Y-m-d', strtotime($member['date_fin'] . ' +1 month'));
        
        // Mettre à jour la date de fin
        $stmt = $pdo->prepare("UPDATE members SET date_fin = ? WHERE id = ?");
        $result = $stmt->execute([$newEndDate, $memberId]);
        
        if ($result) {
            // Ajouter un paiement avec la date actuelle
            $stmt = $pdo->prepare("INSERT INTO payments (member_id, montant, date_paiement) VALUES (?, ?, NOW())");
            $stmt->execute([$memberId, $member['montant']]);
        }
        
        $pdo->commit();
        return $result;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * Obtenir l'historique des paiements d'un membre
 */
function getMemberPayments($pdo, $memberId) {
    $stmt = $pdo->prepare("
        SELECT * FROM payments 
        WHERE member_id = ? 
        ORDER BY date_paiement DESC
    ");
    $stmt->execute([$memberId]);
    return $stmt->fetchAll();
}

/**
 * Obtenir les notes d'un membre
 */
function getMemberNotes($pdo, $memberId) {
    $stmt = $pdo->prepare("
        SELECT * FROM notes 
        WHERE member_id = ? 
        ORDER BY date_note DESC
    ");
    $stmt->execute([$memberId]);
    return $stmt->fetchAll();
}

/**
 * Ajouter une note à un membre
 */
function addMemberNote($pdo, $memberId, $text) {
    $stmt = $pdo->prepare("INSERT INTO notes (member_id, texte) VALUES (?, ?)");
    return $stmt->execute([$memberId, $text]);
}

/**
 * Obtenir les paiements en retard
 */
function getOverduePayments($pdo) {
    $stmt = $pdo->query("
        SELECT *, DATEDIFF(CURDATE(), date_fin) as days_overdue
        FROM members 
        WHERE date_fin < CURDATE()
        ORDER BY date_fin ASC
    ");
    return $stmt->fetchAll();
}

/**
 * Obtenir l'historique global des paiements
 */
function getGlobalPaymentHistory($pdo, $limit = 50) {
    $stmt = $pdo->prepare("
        SELECT p.*, m.prenom, m.nom, m.cin
        FROM payments p
        JOIN members m ON p.member_id = m.id
        ORDER BY p.date_paiement DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Valider le format CIN marocain
 */
function validateCIN($cin) {
    // Format CIN marocain : 2 lettres + au moins 1 chiffre (pas obligatoirement 6)
    return preg_match('/^[A-Z]{2}[0-9]+$/', strtoupper($cin));
}

/**
 * Formater le CIN pour l'affichage
 */
function formatCIN($cin) {
    return strtoupper($cin);
}

/**
 * Calculer l'ancienneté en mois
 */
function calculateMembershipDuration($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $interval = $start->diff($end);
    return $interval->m + ($interval->y * 12);
}

/**
 * Supprimer un membre
 */
function removeMember($pdo, $memberId) {
    try {
        $pdo->beginTransaction();
        
        // Supprimer les paiements associés
        $stmt = $pdo->prepare("DELETE FROM payments WHERE member_id = ?");
        $stmt->execute([$memberId]);
        
        // Supprimer les notes associées
        $stmt = $pdo->prepare("DELETE FROM notes WHERE member_id = ?");
        $stmt->execute([$memberId]);
        
        // Supprimer le membre
        $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
        $result = $stmt->execute([$memberId]);
        
        $pdo->commit();
        return $result;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * Nettoyer les données d'entrée
 */
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Générer une réponse JSON
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>

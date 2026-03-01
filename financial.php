<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Récupérer les données financières
$upcomingRenewals = getUpcomingRenewals($pdo, 7);
$overduePayments = getOverduePayments($pdo);
$paymentHistory = getGlobalPaymentHistory($pdo, 50);
$stats = getDashboardStats($pdo);

// Calculer les statistiques financières
$totalRevenue = 0;
$monthlyRevenue = 0;
$currentMonth = date('Y-m');

foreach ($paymentHistory as $payment) {
    $totalRevenue += $payment['montant'];
    if (strpos($payment['date_paiement'], $currentMonth) === 0) {
        $monthlyRevenue += $payment['montant'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Lahwachma - Finances & Facturation</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-dumbbell"></i>
                    <span>Gym Lahwachma</span>
                </div>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="index.php" class="menu-link">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="members.php" class="menu-link">
                        <i class="fas fa-users"></i>
                        <span>Tous les Membres</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="add-member.php" class="menu-link">
                        <i class="fas fa-user-plus"></i>
                        <span>Ajouter Membre</span>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="financial.php" class="menu-link">
                        <i class="fas fa-chart-line"></i>
                        <span>Finances & Facturation</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <h1>Finances & Facturation</h1>
                    <p>Gestion des revenus et suivi des paiements</p>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <!-- Statistiques financières -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo number_format($monthlyRevenue, 0, ',', ' '); ?> DH</h3>
                            <p>Revenus du Mois</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo number_format($totalRevenue, 0, ',', ' '); ?> DH</h3>
                            <p>Revenus Totaux</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo count($overduePayments); ?></h3>
                            <p>Paiements en Retard</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo count($upcomingRenewals); ?></h3>
                            <p>Renouvellements à Venir</p>
                        </div>
                    </div>
                </div>

                <!-- Paiements en retard -->
                <?php if (!empty($overduePayments)): ?>
                <div class="table-container">
                    <div class="table-header">
                        <h2>Paiements en Retard</h2>
                    </div>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Membre</th>
                                    <th>CIN</th>
                                    <th>Montant</th>
                                    <th>Date d'Expiration</th>
                                    <th>Jours de Retard</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($overduePayments as $member): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['cin']); ?></td>
                                    <td><?php echo number_format($member['montant'], 0, ',', ' '); ?> DH</td>
                                    <td><?php echo date('d/m/Y', strtotime($member['date_fin'])); ?></td>
                                    <td>
                                        <span class="status-badge overdue">
                                            <?php echo $member['days_overdue']; ?> jours
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-primary" onclick="renewMembership(<?php echo $member['id']; ?>)">
                                            <i class="fas fa-sync"></i>
                                            Renouveler
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Renouvellements à venir -->
                <div class="table-container">
                    <div class="table-header">
                        <h2>Renouvellements à Venir (7 jours)</h2>
                    </div>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Membre</th>
                                    <th>CIN</th>
                                    <th>Montant</th>
                                    <th>Date d'Expiration</th>
                                    <th>Jours Restants</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($upcomingRenewals)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 2rem;">
                                        <i class="fas fa-calendar-check" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                                        <p style="color: var(--gray-500);">Aucun renouvellement prévu</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($upcomingRenewals as $member): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['cin']); ?></td>
                                    <td><?php echo number_format($member['montant'], 0, ',', ' '); ?> DH</td>
                                    <td><?php echo date('d/m/Y', strtotime($member['date_fin'])); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $member['days_left'] <= 3 ? 'warning' : 'active'; ?>">
                                            <?php echo $member['days_left']; ?> jours
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-primary" onclick="renewMembership(<?php echo $member['id']; ?>)">
                                            <i class="fas fa-sync"></i>
                                            Renouveler
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Historique global des paiements -->
                <div class="table-container">
                    <div class="table-header">
                        <h2>Historique Global des Paiements</h2>
                    </div>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Membre</th>
                                    <th>CIN</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($paymentHistory)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 2rem;">
                                        <i class="fas fa-receipt" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                                        <p style="color: var(--gray-500);">Aucun paiement enregistré</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($paymentHistory as $payment): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($payment['date_paiement'])); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($payment['prenom'] . ' ' . $payment['nom']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($payment['cin']); ?></td>
                                    <td><?php echo number_format($payment['montant'], 0, ',', ' '); ?> DH</td>
                                    <td>
                                        <span class="status-badge active">Payé</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

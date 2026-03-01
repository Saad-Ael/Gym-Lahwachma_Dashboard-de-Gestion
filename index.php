<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Vérifier si l'utilisateur est connecté (pour l'instant, on simule une connexion)
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['logged_in'] = true; // Simulation de connexion
}

// Récupérer les statistiques pour le dashboard
$stats = getDashboardStats($pdo);
$upcomingRenewals = getUpcomingRenewals($pdo, 7);
$expiringToday = getExpiringToday($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Lahwachma - Dashboard</title>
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
                <li class="menu-item active">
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
                <li class="menu-item">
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
                    <h1>Dashboard</h1>
                    <p class="current-time" id="currentTime"></p>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span>Admin</span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['total_members']; ?></h3>
                            <p>Membres Actifs</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['renewals_tomorrow']; ?></h3>
                            <p>Renouvellements Demain</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo $stats['expiring_today']; ?></h3>
                            <p>Expirent Aujourd'hui</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                        <div class="stat-content">
                            <h3><?php echo number_format($stats['monthly_revenue'], 0, ',', ' '); ?> DH</h3>
                            <p>Revenus du Mois</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h2>Actions Rapides</h2>
                    <div class="action-buttons">
                        <a href="add-member.php" class="action-btn primary">
                            <i class="fas fa-user-plus"></i>
                            <span>Ajouter un Membre</span>
                        </a>
                        <a href="members.php" class="action-btn secondary">
                            <i class="fas fa-search"></i>
                            <span>Rechercher Membre</span>
                        </a>
                        <a href="financial.php" class="action-btn secondary">
                            <i class="fas fa-chart-bar"></i>
                            <span>Voir les Finances</span>
                        </a>
                    </div>
                </div>

                <!-- Expiring Today -->
                <?php if (!empty($expiringToday)): ?>
                <div class="expiring-today">
                    <h2>Abonnements Expirant Aujourd'hui</h2>
                    <div class="expiring-list">
                        <?php foreach ($expiringToday as $member): ?>
                        <div class="expiring-item">
                            <div class="member-info">
                                <h4><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></h4>
                                <p>CIN: <?php echo htmlspecialchars($member['cin']); ?></p>
                            </div>
                            <div class="member-actions">
                                <button class="btn-renew" onclick="renewMembership(<?php echo $member['id']; ?>)">
                                    <i class="fas fa-sync"></i>
                                    Renouveler
                                </button>
                                <button class="btn-remove" onclick="removeNotification(<?php echo $member['id']; ?>)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Upcoming Renewals -->
                <div class="upcoming-renewals">
                    <h2>Renouvellements à Venir (7 jours)</h2>
                    <div class="renewals-list">
                        <?php foreach ($upcomingRenewals as $member): ?>
                        <div class="renewal-item">
                            <div class="member-info">
                                <h4><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></h4>
                                <p>Expire le: <?php echo date('d/m/Y', strtotime($member['date_fin'])); ?></p>
                            </div>
                            <div class="days-left">
                                <span class="days-badge"><?php echo $member['days_left']; ?> jours</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Récupérer le terme de recherche
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$members = getAllMembers($pdo, $search);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Lahwachma - Tous les Membres</title>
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
                <li class="menu-item active">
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
                    <h1>Tous les Membres</h1>
                    <p>Gestion des abonnements et informations membres</p>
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
                <div class="table-container">
                    <div class="table-header">
                        <h2>Liste des Membres</h2>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Rechercher par nom, prénom ou CIN..." 
                                   value="<?php echo htmlspecialchars($search); ?>" 
                                   onkeyup="performSearch(this.value)">
                        </div>
                    </div>
                    
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom & Prénom</th>
                                    <th>CIN</th>
                                    <th>Contact</th>
                                    <th>Montant</th>
                                    <th>Date Début</th>
                                    <th>Date Fin</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($members)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 2rem;">
                                        <i class="fas fa-users" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                                        <p style="color: var(--gray-500);">Aucun membre trouvé</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($members as $member): ?>
                                <tr onclick="viewMember(<?php echo $member['id']; ?>)" style="cursor: pointer;">
                                    <td>
                                        <strong><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['cin']); ?></td>
                                    <td><?php echo htmlspecialchars($member['contact'] ?? 'N/A'); ?></td>
                                    <td><?php echo number_format($member['montant'], 0, ',', ' '); ?> DH</td>
                                    <td><?php echo date('d/m/Y', strtotime($member['date_debut'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($member['date_fin'])); ?></td>
                                    <td>
                                        <?php
                                        $today = new DateTime();
                                        $endDate = new DateTime($member['date_fin']);
                                        $diff = $today->diff($endDate);
                                        $daysLeft = $diff->days;
                                        
                                        if ($endDate < $today) {
                                            echo '<span class="status-badge overdue">En retard</span>';
                                        } elseif ($daysLeft == 0) {
                                            echo '<span class="status-badge expiring">Expire aujourd\'hui</span>';
                                        } elseif ($daysLeft <= 7) {
                                            echo '<span class="status-badge warning">Expire dans ' . $daysLeft . ' jours</span>';
                                        } else {
                                            echo '<span class="status-badge active">Actif</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-primary" onclick="event.stopPropagation(); viewMember(<?php echo $member['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-secondary" onclick="event.stopPropagation(); renewMembership(<?php echo $member['id']; ?>)">
                                                <i class="fas fa-sync"></i>
                                            </button>
                                        </div>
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
    <script>
        function performSearch(query) {
            if (query.length >= 2 || query.length === 0) {
                window.location.href = 'members.php?search=' + encodeURIComponent(query);
            }
        }
    </script>
</body>
</html>

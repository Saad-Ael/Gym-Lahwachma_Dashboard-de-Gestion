<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Récupérer l'ID du membre
$memberId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$memberId) {
    header('Location: members.php');
    exit;
}

// Récupérer les informations du membre
$member = getMemberById($pdo, $memberId);
if (!$member) {
    header('Location: members.php');
    exit;
}

// Récupérer l'historique des paiements
$payments = getMemberPayments($pdo, $memberId);

// Récupérer les notes
$notes = getMemberNotes($pdo, $memberId);

// Traitement de l'ajout de note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
    $noteText = sanitizeInput($_POST['note_text']);
    if (!empty($noteText)) {
        if (addMemberNote($pdo, $memberId, $noteText)) {
            $success_message = 'Note ajoutée avec succès';
            $notes = getMemberNotes($pdo, $memberId); // Recharger les notes
        } else {
            $error_message = 'Erreur lors de l\'ajout de la note';
        }
    }
}

// Calculer l'ancienneté
$anciennete = calculateMembershipDuration($member['date_debut'], $member['date_fin']);

// Calculer le statut
$today = new DateTime();
$endDate = new DateTime($member['date_fin']);
$diff = $today->diff($endDate);
$daysLeft = $diff->days;
$isOverdue = $endDate < $today;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Lahwachma - Profil de <?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></title>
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
                    <h1>Profil du Membre</h1>
                    <p><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></p>
                </div>
                <div class="header-right">
                    <div class="action-buttons">
                        <button class="btn btn-primary" onclick="renewMembership(<?php echo $member['id']; ?>)">
                            <i class="fas fa-sync"></i>
                            Renouveler
                        </button>
                        <button class="btn btn-danger" onclick="removeMember(<?php echo $member['id']; ?>)">
                            <i class="fas fa-trash"></i>
                            Supprimer
                        </button>
                        <a href="members.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Retour
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <?php if (isset($success_message)): ?>
                <div class="notification success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                <div class="notification error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error_message; ?>
                </div>
                <?php endif; ?>

                <!-- Informations du membre -->
                <div class="member-profile">
                    <div class="member-info-card">
                        <h3>Informations Personnelles</h3>
                        <div class="info-row">
                            <span class="info-label">Nom complet :</span>
                            <span class="info-value"><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">CIN :</span>
                            <span class="info-value"><?php echo htmlspecialchars($member['cin']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Contact :</span>
                            <span class="info-value"><?php echo htmlspecialchars($member['contact'] ?? 'Non renseigné'); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Membre depuis :</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($member['date_debut'])); ?></span>
                        </div>
                    </div>

                    <div class="membership-info-card">
                        <h3>Détails de l'Abonnement</h3>
                        <div class="info-row">
                            <span class="info-label">Montant :</span>
                            <span class="info-value"><?php echo number_format($member['montant'], 0, ',', ' '); ?> DH</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Date de début :</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($member['date_debut'])); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Date de fin :</span>
                            <span class="info-value"><?php echo date('d/m/Y', strtotime($member['date_fin'])); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Ancienneté :</span>
                            <span class="info-value"><?php echo $anciennete; ?> mois</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Statut :</span>
                            <span class="info-value">
                                <?php if ($isOverdue): ?>
                                    <span class="status-badge overdue">En retard (<?php echo abs($daysLeft); ?> jours)</span>
                                <?php elseif ($daysLeft == 0): ?>
                                    <span class="status-badge expiring">Expire aujourd'hui</span>
                                <?php elseif ($daysLeft <= 7): ?>
                                    <span class="status-badge warning">Expire dans <?php echo $daysLeft; ?> jours</span>
                                <?php else: ?>
                                    <span class="status-badge active">Actif</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Historique des paiements -->
                <div class="table-container">
                    <div class="table-header">
                        <h2>Historique des Paiements</h2>
                    </div>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date de Paiement</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($payments)): ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; padding: 2rem;">
                                        <i class="fas fa-receipt" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                                        <p style="color: var(--gray-500);">Aucun paiement enregistré</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($payment['date_paiement'])); ?></td>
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

                <!-- Section des notes -->
                <div class="table-container">
                    <div class="table-header">
                        <h2>Notes du Staff</h2>
                        <button class="btn btn-primary" onclick="toggleNoteForm()">
                            <i class="fas fa-plus"></i>
                            Ajouter une Note
                        </button>
                    </div>
                    
                    <!-- Formulaire d'ajout de note (masqué par défaut) -->
                    <div id="noteForm" style="display: none; padding: 1.5rem; border-bottom: 1px solid var(--gray-200);">
                        <form method="POST" action="member-profile.php?id=<?php echo $memberId; ?>">
                            <div class="form-group">
                                <label for="note_text">Nouvelle note :</label>
                                <textarea id="note_text" name="note_text" rows="3" required 
                                          placeholder="Ajouter une note sur ce membre..."></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary" onclick="toggleNoteForm()">
                                    Annuler
                                </button>
                                <button type="submit" name="add_note" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="notes-list">
                        <?php if (empty($notes)): ?>
                        <div style="text-align: center; padding: 2rem;">
                            <i class="fas fa-sticky-note" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                            <p style="color: var(--gray-500);">Aucune note enregistrée</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($notes as $note): ?>
                        <div class="note-item">
                            <div class="note-content">
                                <p><?php echo nl2br(htmlspecialchars($note['texte'])); ?></p>
                                <small style="color: var(--gray-500);">
                                    <?php echo date('d/m/Y H:i', strtotime($note['date_note'])); ?>
                                </small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
    <script>
        function toggleNoteForm() {
            const form = document.getElementById('noteForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>

<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$success_message = '';
$error_message = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = sanitizeInput($_POST['prenom']);
    $nom = sanitizeInput($_POST['nom']);
    $cin = strtoupper(sanitizeInput($_POST['cin']));
    $montant = floatval($_POST['montant']);
    $contact = sanitizeInput($_POST['contact']);
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    
    // Validation
    $errors = [];
    
    if (empty($prenom)) $errors[] = 'Le prénom est requis';
    if (empty($nom)) $errors[] = 'Le nom est requis';
    if (empty($cin) || !validateCIN($cin)) $errors[] = 'Le CIN doit être au format AB123456';
    if ($montant <= 0) $errors[] = 'Le montant doit être positif';
    if (empty($date_debut)) $errors[] = 'La date de début est requise';
    if (empty($date_fin)) $errors[] = 'La date de fin est requise';
    if ($date_fin <= $date_debut) $errors[] = 'La date de fin doit être après la date de début';
    
    if (empty($errors)) {
        try {
            $data = [
                'prenom' => $prenom,
                'nom' => $nom,
                'cin' => $cin,
                'montant' => $montant,
                'contact' => $contact,
                'date_debut' => $date_debut,
                'date_fin' => $date_fin
            ];
            
            if (addMember($pdo, $data)) {
                $success_message = 'Membre ajouté avec succès !';
                // Rediriger vers la liste des membres après 2 secondes
                header("refresh:2;url=members.php");
            } else {
                $error_message = 'Erreur lors de l\'ajout du membre';
            }
        } catch (Exception $e) {
            $error_message = 'Erreur : ' . $e->getMessage();
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Lahwachma - Ajouter un Membre</title>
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
                <li class="menu-item active">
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
                    <h1>Ajouter un Membre</h1>
                    <p>Enregistrer un nouveau membre dans le système</p>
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
                <div class="form-container">
                    <?php if ($success_message): ?>
                    <div class="notification success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $success_message; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                    <div class="notification error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error_message; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form id="memberForm" method="POST" action="add-member.php">
                        <div class="form-group">
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" required 
                                   value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" required 
                                   value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="cin">CIN (Carte d'Identité Nationale) *</label>
                            <input type="text" id="cin" name="cin" required 
                                   placeholder="AB123456" maxlength="10"
                                   value="<?php echo isset($_POST['cin']) ? htmlspecialchars($_POST['cin']) : ''; ?>">
                            <small style="color: var(--gray-500); font-size: 0.75rem;">
                                Format: 2 lettres suivies de chiffres (ex: AB123456, AB123, etc.)
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="montant">Montant de l'abonnement (DH) *</label>
                            <input type="number" id="montant" name="montant" required 
                                   min="0" step="0.01"
                                   value="<?php echo isset($_POST['montant']) ? htmlspecialchars($_POST['montant']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="contact">Numéro de téléphone</label>
                            <input type="tel" id="contact" name="contact" 
                                   placeholder="0612345678"
                                   value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="date_debut">Date de début *</label>
                            <input type="date" id="date_debut" name="date_debut" required 
                                   value="<?php echo isset($_POST['date_debut']) ? $_POST['date_debut'] : date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="date_fin">Date de fin *</label>
                            <input type="date" id="date_fin" name="date_fin" required 
                                   value="<?php echo isset($_POST['date_fin']) ? $_POST['date_fin'] : date('Y-m-d', strtotime('+1 month')); ?>">
                        </div>
                        
                        <div class="form-actions">
                            <a href="members.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Enregistrer le Membre
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
    <script>
        // Auto-formatage du CIN
        document.getElementById('cin').addEventListener('input', function() {
            let value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (value.length > 2) {
                const letters = value.substring(0, 2);
                const numbers = value.substring(2, 10);
                value = letters + numbers;
            }
            this.value = value;
        });
        
        // Auto-calcul de la date de fin
        document.getElementById('date_debut').addEventListener('change', function() {
            const startDate = new Date(this.value);
            if (startDate) {
                const endDate = new Date(startDate);
                endDate.setMonth(endDate.getMonth() + 1);
                document.getElementById('date_fin').value = endDate.toISOString().split('T')[0];
            }
        });
        
        // Validation du formulaire
        document.getElementById('memberForm').addEventListener('submit', function(e) {
            if (!validateMemberForm()) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

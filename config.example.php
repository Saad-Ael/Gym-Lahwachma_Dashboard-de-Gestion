<?php
/**
 * Fichier de configuration d'exemple pour Gym Lahwachma
 * Copiez ce fichier vers config/database.php et modifiez les valeurs selon votre environnement
 */

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'gym_lahwachma');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration de l'application
define('APP_NAME', 'Gym Lahwachma');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/gym-lahwachma');

// Configuration de sécurité
define('SESSION_LIFETIME', 3600); // 1 heure
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Configuration des notifications
define('NOTIFICATION_EMAIL', 'admin@gym-lahwachma.com');
define('NOTIFICATION_PHONE', '+212 6 12 34 56 78');

// Configuration des abonnements
define('DEFAULT_MEMBERSHIP_DURATION', 30); // jours
define('RENEWAL_REMINDER_DAYS', 7); // jours avant expiration
define('OVERDUE_GRACE_PERIOD', 3); // jours de grâce après expiration

// Configuration des montants
define('MIN_MEMBERSHIP_AMOUNT', 200); // DH
define('MAX_MEMBERSHIP_AMOUNT', 1000); // DH

// Configuration de l'interface
define('ITEMS_PER_PAGE', 20);
define('SEARCH_MIN_LENGTH', 2);

// Configuration des logs
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_FILE', 'logs/app.log');

// Configuration de l'environnement
define('ENVIRONMENT', 'development'); // development, production
define('DEBUG_MODE', true);

// Configuration de la base de données
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    if (ENVIRONMENT === 'development') {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    } else {
        die("Erreur de connexion à la base de données. Veuillez contacter l'administrateur.");
    }
}

// Fonction pour obtenir la connexion PDO
function getDBConnection() {
    global $pdo;
    return $pdo;
}

// Configuration des timezones
date_default_timezone_set('Africa/Casablanca');

// Configuration des erreurs PHP
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', LOG_FILE);
}
?>

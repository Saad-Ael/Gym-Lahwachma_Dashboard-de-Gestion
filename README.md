# Gym Lahwachma - Dashboard de Gestion

Un système de gestion complet pour salle de sport avec interface moderne et responsive.

## 🎯 Fonctionnalités

### Dashboard Principal
- **Statistiques en temps réel** : Membres actifs, renouvellements, revenus
- **Horloge en temps réel** avec date et heure
- **Actions rapides** : Ajout de membre, recherche, finances
- **Notifications** : Abonnements expirant aujourd'hui
- **Renouvellements à venir** : Vue sur 7 jours

### Gestion des Membres
- **Liste complète** avec recherche par nom, prénom ou CIN
- **Profil détaillé** de chaque membre
- **Historique des paiements** complet
- **Système de notes** pour le staff
- **Renouvellement d'abonnement** en un clic

### Finances & Facturation
- **Paiements en retard** avec calcul automatique des jours
- **Renouvellements à venir** (7 jours)
- **Historique global** des transactions
- **Statistiques financières** détaillées

### Design & Interface
- **Palette de couleurs bleue** harmonisée
- **Design responsive** (PC, tablette, mobile)
- **Animations fluides** et interactions modernes
- **Interface intuitive** et professionnelle

## 🛠️ Installation

### Prérequis
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone https://github.com/Saad-Ael/Gym-Lahwachma_Dashboard-de-Gestion.git
   cd gym-lahwachma
   ```

2. **Configurer la base de données**
   - Créer une base de données MySQL
   - Importer le fichier `database/schema.sql`
   - Modifier les paramètres dans `config/database.php`

3. **Configurer le serveur web**
   - Placer le projet dans le répertoire web
   - Configurer les permissions d'écriture si nécessaire

4. **Accéder à l'application**
   - Ouvrir `http://votre-domaine/gym-lahwachma/`
   - Le système est prêt à l'emploi !

## 📁 Structure du Projet

```
gym-lahwachma/
├── assets/
│   ├── css/
│   │   └── style.css          # Styles CSS principaux
│   ├── js/
│   │   └── script.js          # JavaScript pour interactions
│   └── images/                # Images et icônes
├── config/
│   └── database.php           # Configuration base de données
├── includes/
│   └── functions.php          # Fonctions utilitaires PHP
├── api/                       # Endpoints API
│   ├── renew-membership.php
│   ├── search.php
│   └── dashboard-stats.php
├── database/
│   └── schema.sql             # Script de création BDD
├── pages/                     # Pages supplémentaires
├── index.php                  # Dashboard principal
├── members.php                # Liste des membres
├── add-member.php             # Ajout de membre
├── member-profile.php         # Profil membre
├── financial.php              # Finances & facturation
└── README.md                  # Documentation
```

## 🗄️ Base de Données

### Tables Principales

#### `members`
- `id` : Identifiant unique
- `prenom` : Prénom du membre
- `nom` : Nom du membre
- `cin` : Carte d'identité nationale (format AB123456)
- `montant` : Montant de l'abonnement
- `contact` : Numéro de téléphone
- `date_debut` : Date de début d'abonnement
- `date_fin` : Date de fin d'abonnement

#### `payments`
- `id` : Identifiant unique
- `member_id` : Référence au membre
- `montant` : Montant du paiement
- `date_paiement` : Date et heure du paiement

#### `notes`
- `id` : Identifiant unique
- `member_id` : Référence au membre
- `texte` : Contenu de la note
- `date_note` : Date de création

## 🎨 Personnalisation

### Couleurs
Le système utilise une palette de couleurs bleue personnalisable dans `assets/css/style.css` :

```css
:root {
    --primary-blue: #1e40af;
    --secondary-blue: #3b82f6;
    --light-blue: #dbeafe;
    --sky-blue: #0ea5e9;
    --navy-blue: #1e3a8a;
}
```

### Fonctionnalités
- Modifier les fonctions dans `includes/functions.php`
- Ajouter de nouveaux endpoints dans le dossier `api/`
- Personnaliser l'interface dans `assets/css/style.css`

## 📱 Responsive Design

Le système s'adapte automatiquement à :
- **Desktop** : Interface complète avec sidebar
- **Tablette** : Sidebar rétractable
- **Mobile** : Interface optimisée tactile

## 🔒 Sécurité

- **Validation des données** : Tous les inputs sont validés
- **Protection XSS** : Échappement des données utilisateur
- **Requêtes préparées** : Protection contre les injections SQL
- **Validation CIN** : Format marocain strict (AB123456)

## 🚀 Fonctionnalités Avancées

### Recherche Intelligente
- Recherche en temps réel par nom, prénom ou CIN
- Suggestions automatiques
- Filtrage instantané

### Notifications
- Abonnements expirant aujourd'hui
- Renouvellements à venir
- Paiements en retard

### Statistiques
- Revenus mensuels et totaux
- Nombre de membres actifs
- Taux de renouvellement

## 📞 Support

Pour toute question ou problème :
1. Vérifier la configuration de la base de données
2. Consulter les logs d'erreur PHP
3. Vérifier les permissions des fichiers
Si aucune de ces solutions n'a fonctionné et que vous rencontrez toujours des problèmes, laissez un commentaire ou contactez-moi par e-mail, je vous aiderai.

### 👨‍💻 Author

Saad Ait Elhammoumia
GitHub: https://github.com/Saad-Ael


### 📄 License

Ce projet a été réalisé pour le Gym Lahwachma à des fins pédagogiques. Toutes les données et informations sur les membres sont des images utilisées à titre d'exemple uniquement.


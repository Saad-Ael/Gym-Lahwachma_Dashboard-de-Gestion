/**
 JavaScript pour les interactions
 */

// Variables globales
let currentTimeInterval;
let searchTimeout;

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialiser l'application
 */
function initializeApp() {
    startClock();
    initializeSearch();
    initializeModals();
    initializeAnimations();
    initializeSidebar();
}

/**
 * Démarrer l'horloge en temps réel
 */
function startClock() {
    const timeElement = document.getElementById('currentTime');
    if (!timeElement) return;

    function updateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        timeElement.textContent = now.toLocaleDateString('fr-FR', options);
    }

    updateTime();
    currentTimeInterval = setInterval(updateTime, 1000);
}

/**
 * Initialiser la fonctionnalité de recherche
 */
function initializeSearch() {
    const searchInput = document.querySelector('.search-box input');
    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        searchTimeout = setTimeout(() => {
            if (query.length >= 2) {
                performSearch(query);
            } else if (query.length === 0) {
                clearSearch();
            }
        }, 300);
    });
}

/**
 * Effectuer une recherche
 */
function performSearch(query) {
    // Animation de chargement
    showLoading();
    
    // Simulation d'une requête AJAX
    fetch(`api/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data);
            hideLoading();
        })
        .catch(error => {
            console.error('Erreur de recherche:', error);
            hideLoading();
            showNotification('Erreur lors de la recherche', 'error');
        });
}

/**
 * Afficher les résultats de recherche
 */
function displaySearchResults(results) {
    const resultsContainer = document.getElementById('searchResults');
    if (!resultsContainer) return;

    if (results.length === 0) {
        resultsContainer.innerHTML = '<p class="no-results">Aucun membre trouvé</p>';
        return;
    }

    const html = results.map(member => `
        <div class="search-result-item" onclick="viewMember(${member.id})">
            <div class="member-info">
                <h4>${member.prenom} ${member.nom}</h4>
                <p>CIN: ${member.cin}</p>
            </div>
            <div class="member-status">
                <span class="status-badge ${getStatusClass(member.date_fin)}">
                    ${getStatusText(member.date_fin)}
                </span>
            </div>
        </div>
    `).join('');

    resultsContainer.innerHTML = html;
}

/**
 * Effacer la recherche
 */
function clearSearch() {
    const resultsContainer = document.getElementById('searchResults');
    if (resultsContainer) {
        resultsContainer.innerHTML = '';
    }
}

/**
 * Obtenir la classe CSS du statut
 */
function getStatusClass(dateFin) {
    const today = new Date();
    const endDate = new Date(dateFin);
    const diffTime = endDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays < 0) return 'overdue';
    if (diffDays === 0) return 'expiring';
    if (diffDays <= 7) return 'warning';
    return 'active';
}

/**
 * Obtenir le texte du statut
 */
function getStatusText(dateFin) {
    const today = new Date();
    const endDate = new Date(dateFin);
    const diffTime = endDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays < 0) return `En retard (${Math.abs(diffDays)} jours)`;
    if (diffDays === 0) return 'Expire aujourd\'hui';
    if (diffDays <= 7) return `Expire dans ${diffDays} jours`;
    return 'Actif';
}

/**
 * Renouveler l'abonnement d'un membre
 */
function renewMembership(memberId) {
    if (!confirm('Êtes-vous sûr de vouloir renouveler cet abonnement ?')) {
        return;
    }

    showLoading();
    
    fetch('api/renew-membership.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ member_id: memberId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Abonnement renouvelé avec succès', 'success');
            // Recharger la page ou mettre à jour l'interface
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showNotification(data.message || 'Erreur lors du renouvellement', 'error');
        }
        hideLoading();
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Erreur lors du renouvellement', 'error');
        hideLoading();
    });
}

/**
 * Supprimer une notification
 */
function removeNotification(memberId) {
    const element = event.target.closest('.expiring-item');
    if (element) {
        element.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => {
            element.remove();
        }, 300);
    }
}

/**
 * Afficher le profil d'un membre
 */
function viewMember(memberId) {
    window.location.href = `member-profile.php?id=${memberId}`;
}

/**
 * Supprimer un membre
 */
function removeMember(memberId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce membre ? Cette action est irréversible.')) {
        return;
    }

    showLoading();
    
    fetch('api/remove-member.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ member_id: memberId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Membre supprimé avec succès', 'success');
            // Rediriger vers la liste des membres
            setTimeout(() => {
                window.location.href = 'members.php';
            }, 1500);
        } else {
            showNotification(data.message || 'Erreur lors de la suppression', 'error');
        }
        hideLoading();
    })
    .catch(error => {
        console.error('Erreur:', error);
        showNotification('Erreur lors de la suppression', 'error');
        hideLoading();
    });
}

/**
 * Initialiser les modales
 */
function initializeModals() {
    // Gestion des modales de confirmation
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-confirm')) {
            e.preventDefault();
            const action = e.target.getAttribute('data-action');
            const memberId = e.target.getAttribute('data-member-id');
            
            if (action === 'renew') {
                renewMembership(memberId);
            }
        }
    });
}

/**
 * Initialiser les animations
 */
function initializeAnimations() {
    // Animation d'apparition des cartes
    const cards = document.querySelectorAll('.stat-card, .action-btn, .expiring-item, .renewal-item');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease-out';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

/**
 * Initialiser la sidebar mobile
 */
function initializeSidebar() {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
    }
    
    // Fermer la sidebar en cliquant à l'extérieur sur mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });
}

/**
 * Afficher une notification
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Supprimer la notification après 5 secondes
    setTimeout(() => {
        notification.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

/**
 * Afficher l'indicateur de chargement
 */
function showLoading() {
    const existingLoader = document.querySelector('.loading-overlay');
    if (existingLoader) return;
    
    const loader = document.createElement('div');
    loader.className = 'loading-overlay';
    loader.innerHTML = '<div class="loading"></div>';
    loader.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
    `;
    
    document.body.appendChild(loader);
}

/**
 * Masquer l'indicateur de chargement
 */
function hideLoading() {
    const loader = document.querySelector('.loading-overlay');
    if (loader) {
        loader.remove();
    }
}

/**
 * Valider le formulaire d'ajout de membre
 */
function validateMemberForm() {
    const form = document.getElementById('memberForm');
    if (!form) return false;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = 'var(--error)';
            isValid = false;
        } else {
            field.style.borderColor = 'var(--gray-300)';
        }
    });
    
    // Validation du CIN
    const cinField = form.querySelector('input[name="cin"]');
    if (cinField && !validateCIN(cinField.value)) {
        cinField.style.borderColor = 'var(--error)';
        showNotification('Format CIN invalide (ex: AB123456)', 'error');
        isValid = false;
    }
    
    return isValid;
}

/**
 * Valider le format CIN marocain
 */
function validateCIN(cin) {
    const cinRegex = /^[A-Z]{2}[0-9]+$/;
    return cinRegex.test(cin.toUpperCase());
}

/**
 * Formater le CIN en temps réel
 */
function formatCINInput(input) {
    input.addEventListener('input', function() {
        let value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        
        // Limiter à 2 lettres + chiffres (max 10 caractères total)
        if (value.length > 2) {
            const letters = value.substring(0, 2);
            const numbers = value.substring(2, 10);
            value = letters + numbers;
        }
        
        this.value = value;
    });
}

/**
 * Initialiser les champs de formulaire
 */
function initializeFormFields() {
    const cinInputs = document.querySelectorAll('input[name="cin"]');
    cinInputs.forEach(formatCINInput);
    
    // Auto-formatage des montants
    const amountInputs = document.querySelectorAll('input[name="montant"]');
    amountInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = this.value.replace(/[^0-9.]/g, '');
            this.value = value;
        });
    });
}

/**
 * Gestion des erreurs AJAX
 */
function handleAjaxError(error) {
    console.error('Erreur AJAX:', error);
    showNotification('Une erreur est survenue. Veuillez réessayer.', 'error');
}

/**
 * Rafraîchir les données du dashboard
 */
function refreshDashboard() {
    showLoading();
    
    fetch('api/dashboard-stats.php')
        .then(response => response.json())
        .then(data => {
            updateDashboardStats(data);
            hideLoading();
        })
        .catch(error => {
            handleAjaxError(error);
            hideLoading();
        });
}

/**
 * Mettre à jour les statistiques du dashboard
 */
function updateDashboardStats(stats) {
    const elements = {
        totalMembers: document.querySelector('.stat-card:nth-child(1) h3'),
        renewalsTomorrow: document.querySelector('.stat-card:nth-child(2) h3'),
        expiringToday: document.querySelector('.stat-card:nth-child(3) h3'),
        monthlyRevenue: document.querySelector('.stat-card:nth-child(4) h3')
    };
    
    if (elements.totalMembers) elements.totalMembers.textContent = stats.total_members;
    if (elements.renewalsTomorrow) elements.renewalsTomorrow.textContent = stats.renewals_tomorrow;
    if (elements.expiringToday) elements.expiringToday.textContent = stats.expiring_today;
    if (elements.monthlyRevenue) elements.monthlyRevenue.textContent = new Intl.NumberFormat('fr-FR').format(stats.monthly_revenue) + ' DH';
}

// Initialiser les champs de formulaire au chargement
document.addEventListener('DOMContentLoaded', initializeFormFields);

// Rafraîchir le dashboard toutes les 5 minutes
setInterval(refreshDashboard, 300000);

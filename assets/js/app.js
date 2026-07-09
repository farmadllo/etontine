// Variable globale pour suivre la vue actuellement affichée
let currentView = 'dashboard';

// Dès que la page est complètement chargée
document.addEventListener("DOMContentLoaded", () => {
    loadStats(); // Chargement initial des compteurs (Total épargné et cotisations)

    // Aiguillage automatique de départ selon le rôle de l'utilisateur connecté
    if (typeof USER_ROLE !== 'undefined' && USER_ROLE === 'admin') {
        switchView('admin-dashboard');
    } else {
        switchView('dashboard');
    }
});

// Fonction pour afficher ou masquer la fenêtre pop-up (Modal) de création
function toggleModal() {
    const modal = document.getElementById("tontineModal");
    if (!modal) return;
    
    if (modal.classList.contains("hidden")) {
        modal.classList.remove("hidden");
        setTimeout(() => {
            modal.classList.remove("opacity-0");
            modal.querySelector("div").classList.remove("scale-95");
        }, 10);
    } else {
        modal.classList.add("opacity-0");
        modal.querySelector("div").classList.add("scale-95");
        setTimeout(() => {
            modal.classList.add("hidden");
        }, 300);
    }
}

// Fonction pour basculer dynamiquement entre les onglets de la barre latérale
function switchView(view) {
    currentView = view;
    
    // Éléments du menu Membre
    const linkDashboard = document.getElementById("link-dashboard");
    const linkMesGroupes = document.getElementById("link-mes-groupes");
    const linkTransactions = document.getElementById("link-transactions");
    
    // Éléments du menu Admin
    const linkAdminDashboard = document.getElementById("link-admin-dashboard");
    const linkAdminTontines = document.getElementById("link-admin-tontines");

    // Éléments de structure de la page
    const pageTitle = document.getElementById("page-title");
    const tableTitle = document.getElementById("table-title");
    const tableHeader = document.getElementById("table-header");

    // Réinitialisation conditionnelle des styles des liens de navigation
    if (linkDashboard) linkDashboard.className = "flex items-center space-x-3 p-3 rounded-xl text-indigo-200 hover:bg-indigo-900 hover:text-white transition font-medium";
    if (linkMesGroupes) linkMesGroupes.className = "flex items-center space-x-3 p-3 rounded-xl text-indigo-200 hover:bg-indigo-900 hover:text-white transition font-medium";
    if (linkTransactions) linkTransactions.className = "flex items-center space-x-3 p-3 rounded-xl text-indigo-200 hover:bg-indigo-900 hover:text-white transition font-medium";
    if (linkAdminDashboard) linkAdminDashboard.className = "flex items-center space-x-3 p-3 rounded-xl text-amber-200 hover:bg-indigo-900 hover:text-white transition font-medium";
    if (linkAdminTontines) linkAdminTontines.className = "flex items-center space-x-3 p-3 rounded-xl text-amber-200 hover:bg-indigo-900 hover:text-white transition font-medium";

    // Traitement des vues spécifiques
    if (view === 'dashboard') {
        if (linkDashboard) linkDashboard.className = "flex items-center space-x-3 p-3 rounded-xl bg-indigo-800 text-white font-medium transition";
        if (pageTitle) pageTitle.textContent = "Vue Globale";
        if (tableTitle) tableTitle.textContent = "Tontines disponibles sur la plateforme";
        
        if (tableHeader) {
            tableHeader.innerHTML = `
                <th class="p-4">Nom de la Tontine</th>
                <th class="p-4">Cotisation</th>
                <th class="p-4">Fréquence</th>
                <th class="p-4">Statut</th>
                <th class="p-4 text-center">Actions</th>
            `;
        }
        loadTontines();
    } 
    else if (view === 'mes-groupes') {
        if (linkMesGroupes) linkMesGroupes.className = "flex items-center space-x-3 p-3 rounded-xl bg-indigo-800 text-white font-medium transition";
        if (pageTitle) pageTitle.textContent = "Mes Adhésions";
        if (tableTitle) tableTitle.textContent = "Mes groupes de tontine actifs";
        
        if (tableHeader) {
            tableHeader.innerHTML = `
                <th class="p-4">Nom de la Tontine</th>
                <th class="p-4">Cotisation</th>
                <th class="p-4">Fréquence</th>
                <th class="p-4">Dernier Gagnant</th>
                <th class="p-4 text-center">Actions</th>
            `;
        }
        loadMesTontines();
    } 
    else if (view === 'transactions') {
        if (linkTransactions) linkTransactions.className = "flex items-center space-x-3 p-3 rounded-xl bg-indigo-800 text-white font-medium transition";
        if (pageTitle) pageTitle.textContent = "Mes Mouvements";
        if (tableTitle) tableTitle.textContent = "Historique chronologique de mes versements";
        
        if (tableHeader) {
            tableHeader.innerHTML = `
                <th class="p-4">Tontine Concernée</th>
                <th class="p-4">Montant Versé</th>
                <th class="p-4">Type</th>
                <th class="p-4">Date & Heure</th>
                <th class="p-4 text-center">Statut</th>
            `;
        }
        loadTransactions();
    }
    else if (view === 'admin-dashboard') {
        if (linkAdminDashboard) linkAdminDashboard.className = "flex items-center space-x-3 p-3 rounded-xl bg-amber-600 text-white font-medium transition shadow-md";
        if (pageTitle) pageTitle.textContent = "Supervision Générale";
        if (tableTitle) tableTitle.textContent = "État global de toutes les tontines enregistrées";
        
        if (tableHeader) {
            tableHeader.innerHTML = `
                <th class="p-4">Nom de la Tontine</th>
                <th class="p-4">Cotisation</th>
                <th class="p-4">Fréquence</th>
                <th class="p-4">Statut</th>
                <th class="p-4 text-center">Contrôle</th>
            `;
        }
        loadAdminTontinesDashboard();
        chargerTransactionsAttente(); // 🔄 Chargement automatique des validations en attente
    }
    else if (view === 'admin-tontines') {
        if (linkAdminTontines) linkAdminTontines.className = "flex items-center space-x-3 p-3 rounded-xl bg-amber-600 text-white font-medium transition shadow-md";
        if (pageTitle) pageTitle.textContent = "Gestion des Tirages";
        if (tableTitle) tableTitle.textContent = "Lancement des tirages au sort algorithmiques";
        
        if (tableHeader) {
            tableHeader.innerHTML = `
                <th class="p-4">Nom de la Tontine</th>
                <th class="p-4">Cotisation</th>
                <th class="p-4">Fréquence</th>
                <th class="p-4">Dernier Récipiendaire</th>
                <th class="p-4 text-center">Actions Secrétariat</th>
            `;
        }
        loadAdminTontinesTirages();
    }
}

// [MEMBRE] Charger dynamiquement TOUTES les tontines ouvertes pour inscription
function loadTontines() {
    const tableBody = document.getElementById("tontines-table-body");
    const countBadge = document.getElementById("active-tontines-count");
    if (!tableBody) return;

    fetch("api/get_tontines.php")
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                tableBody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-red-500">Erreur : ${result.message}</td></tr>`;
                return;
            }

            const tontines = result.data;
            if (countBadge) countBadge.textContent = tontines.length;

            if (tontines.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <i data-lucide="folder-open" class="w-8 h-8 text-gray-300"></i>
                                <p>Aucune tontine créée pour le moment.</p>
                            </div>
                        </td>
                    </tr>`;
                lucide.createIcons();
                return;
            }

            tableBody.innerHTML = "";
            tontines.forEach(tontine => {
                const tr = document.createElement("tr");
                tr.className = "hover:bg-gray-50/80 transition";
                const montantFormate = parseFloat(tontine.montant_cotisation).toLocaleString('fr-FR');

                tr.innerHTML = `
                    <td class="p-4 font-semibold text-gray-950">${tontine.titre}</td>
                    <td class="p-4 font-medium text-gray-700">${montantFormate} FCFA</td>
                    <td class="p-4 text-xs">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full font-medium uppercase tracking-wider">
                            ${tontine.frequence}
                        </span>
                    </td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full ${tontine.statut === 'actif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'} uppercase">
                            ${tontine.statut}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <button onclick="rejoindreTontine(${tontine.id})" class="text-xs bg-indigo-600 text-white font-bold px-3 py-1.5 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                            Rejoindre
                        </button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
            lucide.createIcons();
        })
        .catch(error => {
            console.error("Erreur :", error);
            tableBody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-red-500">Erreur de connexion.</td></tr>`;
        });
}

// [MEMBRE] Charger uniquement les tontines rejointes par le membre connecté
function loadMesTontines() {
    const tableBody = document.getElementById("tontines-table-body");
    if (!tableBody) return;

    fetch("api/get_mes_tontines.php")
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                tableBody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-red-500">Erreur : ${result.message}</td></tr>`;
                return;
            }

            const tontines = result.data;

            if (tontines.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <i data-lucide="users" class="w-8 h-8 text-gray-300"></i>
                                <p>Vous n'avez rejoint aucun groupe pour le moment.</p>
                            </div>
                        </td>
                    </tr>`;
                lucide.createIcons();
                return;
            }

            tableBody.innerHTML = "";
            tontines.forEach(tontine => {
                const tr = document.createElement("tr");
                tr.className = "hover:bg-gray-50/80 transition";
                const montantFormate = parseFloat(tontine.montant_cotisation).toLocaleString('fr-FR');
                
                const gagnantText = tontine.dernier_gagnant 
                    ? `<span class="px-2 py-1 bg-amber-50 text-amber-800 text-xs font-bold rounded-lg border border-amber-200">👑 ${tontine.dernier_gagnant}</span>` 
                    : `<span class="text-gray-400 text-xs italic">Aucun tirage</span>`;

                tr.innerHTML = `
                    <td class="p-4 font-semibold text-gray-950">${tontine.titre}</td>
                    <td class="p-4 font-medium text-gray-700">${montantFormate} FCFA</td>
                    <td class="p-4 text-xs">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full font-medium uppercase tracking-wider">
                            ${tontine.frequence}
                        </span>
                    </td>
                    <td class="p-4">${gagnantText}</td>
                    <td class="p-4 text-center">
                        <button onclick="cotiserTontine(${tontine.id}, ${tontine.montant_cotisation})" class="text-xs bg-emerald-600 text-white font-bold px-3 py-1.5 rounded-xl hover:bg-emerald-700 transition shadow-sm">
                            💸 Cotiser
                        </button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
            lucide.createIcons();
        })
        .catch(error => {
            console.error("Erreur :", error);
            tableBody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-red-500">Erreur réseau.</td></tr>`;
        });
}

// [ADMIN] Charger la liste globale en mode Supervision (Avec option de suppression)
function loadAdminTontinesDashboard() {
    const tableBody = document.getElementById("tontines-table-body");
    const countBadge = document.getElementById("active-tontines-count");
    if (!tableBody) return;

    fetch("api/get_tontines.php")
        .then(response => response.json())
        .then(result => {
            if (!result.success) return;
            const tontines = result.data;
            if (countBadge) countBadge.textContent = tontines.length;

            tableBody.innerHTML = "";
            tontines.forEach(tontine => {
                const tr = document.createElement("tr");
                tr.className = "hover:bg-gray-50/80 transition";
                const montantFormate = parseFloat(tontine.montant_cotisation).toLocaleString('fr-FR');

                tr.innerHTML = `
                    <td class="p-4 font-semibold text-gray-950">${tontine.titre}</td>
                    <td class="p-4 font-medium text-gray-700">${montantFormate} FCFA</td>
                    <td class="p-4 text-xs">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full font-medium uppercase tracking-wider">
                            ${tontine.frequence}
                        </span>
                    </td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full ${tontine.statut === 'actif' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'} uppercase">
                            ${tontine.statut}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <button onclick="supprimerTontine(${tontine.id})" class="text-xs bg-red-600 text-white font-bold px-3 py-1.5 rounded-xl hover:bg-red-700 transition shadow-sm">
                            🗑️ Supprimer
                        </button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
            lucide.createIcons();
        });
}

// [ADMIN] Charger l'espace exclusif des Tirages au sort
function loadAdminTontinesTirages() {
    const tableBody = document.getElementById("tontines-table-body");
    if (!tableBody) return;

    fetch("api/get_tontines.php")
        .then(response => response.json())
        .then(result => {
            if (!result.success) return;
            const tontines = result.data;

            tableBody.innerHTML = "";
            tontines.forEach(tontine => {
                const tr = document.createElement("tr");
                tr.className = "hover:bg-gray-50/80 transition";
                const montantFormate = parseFloat(tontine.montant_cotisation).toLocaleString('fr-FR');
                
                const gagnantText = tontine.dernier_gagnant 
                    ? `<span class="px-2 py-1 bg-amber-50 text-amber-800 text-xs font-bold rounded-lg border border-amber-200">👑 ${tontine.dernier_gagnant}</span>` 
                    : `<span class="text-gray-400 text-xs italic">Aucun tirage effectué</span>`;

                tr.innerHTML = `
                    <td class="p-4 font-semibold text-gray-950">${tontine.titre}</td>
                    <td class="p-4 font-medium text-gray-700">${montantFormate} FCFA</td>
                    <td class="p-4 text-xs font-medium uppercase text-slate-500">${tontine.frequence}</td>
                    <td class="p-4">${gagnantText}</td>
                    <td class="p-4 text-center">
                        <button onclick="lancerTirage(${tontine.id})" class="text-xs bg-amber-500 text-white font-bold px-4 py-1.5 rounded-xl hover:bg-amber-600 transition shadow-sm flex items-center space-x-1 mx-auto">
                            <span>🎲 Déclencher le Tirage</span>
                        </button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
            lucide.createIcons();
        });
}

// Intercepteur du formulaire d'enregistrement de Tontine (Exclusivité Admin)
const formCreate = document.getElementById("createTontineForm");
if (formCreate) {
    formCreate.addEventListener("submit", function(e) {
        e.preventDefault();

        const tontineData = {
            titre: document.getElementById("titre").value,
            montant: document.getElementById("montant").value,
            frequence: document.getElementById("frequence").value,
            date_debut: document.getElementById("date_debut").value
        };

        fetch("api/create_tontine.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(tontineData)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert(result.message);
                toggleModal();
                formCreate.reset();
                switchView(currentView);
            } else {
                alert("Erreur : " + result.message);
            }
        })
        .catch(error => {
            console.error("Erreur système :", error);
            alert("Impossible de joindre le serveur.");
        });
    });
}

// Fonction d'inscription à une tontine [MEMBRE]
function rejoindreTontine(id) {
    if (!confirm("Voulez-vous vraiment rejoindre ce groupe de tontine ?")) return;

    fetch("api/rejoindre_tontine.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ tontine_id: id })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert(result.message);
            loadTontines();
        } else {
            alert(result.message);
        }
    })
    .catch(error => {
        console.error("Erreur :", error);
        alert("Erreur réseau, action annulée.");
    });
}

// Fonction pour effectuer un versement/cotisation [MEMBRE]
function cotiserTontine(id, montant) {
    if (!confirm(`Confirmez-vous le versement de ${montant.toLocaleString('fr-FR')} FCFA pour cette tontine ?`)) return;

    fetch("api/effectuer_cotisation.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ tontine_id: id, montant: montant })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert("🎉 " + result.message);
            loadMesTontines(); 
            loadStats();       
        } else {
            alert("Erreur : " + result.message);
        }
    })
    .catch(error => {
        console.error("Erreur :", error);
        alert("Erreur réseau, transaction annulée.");
    });
}

// Fonction pour effectuer les statistiques financières réelles
function loadStats() {
    const totalEpargneBadge = document.getElementById("total-epargne-badge");
    const mesCotisationsBadge = document.getElementById("mes-cotisations-badge");

    if (!totalEpargneBadge || !mesCotisationsBadge) return;

    fetch("api/get_stats.php")
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                const stats = result.stats;
                totalEpargneBadge.textContent = `${stats.total_global.toLocaleString('fr-FR')} FCFA`;
                mesCotisationsBadge.textContent = `${stats.mes_cotisations.toLocaleString('fr-FR')} FCFA`;
            }
        })
        .catch(error => console.error("Erreur stats :", error));
}

// Fonction pour récupérer l'historique complet des transactions [MEMBRE]
function loadTransactions() {
    const tableBody = document.getElementById("tontines-table-body");
    if (!tableBody) return;

    fetch("api/get_transactions.php")
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                tableBody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-red-500">Erreur : ${result.message}</td></tr>`;
                return;
            }

            const txs = result.data;
            if (txs.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <i data-lucide="history" class="w-8 h-8 text-gray-300"></i>
                                <p>Aucun versement n'a été enregistré pour le moment.</p>
                            </div>
                        </td>
                    </tr>`;
                lucide.createIcons();
                return;
            }

            tableBody.innerHTML = "";
            txs.forEach(tx => {
                const tr = document.createElement("tr");
                tr.className = "hover:bg-gray-50/80 transition";
                
                const montantFormate = parseFloat(tx.montant).toLocaleString('fr-FR');
                const dateFormatee = new Date(tx.date_transaction).toLocaleString('fr-FR', {
                    day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
                });

                tr.innerHTML = `
                    <td class="p-4 font-semibold text-gray-950">${tx.tontine_titre}</td>
                    <td class="p-4 font-bold text-emerald-600">+ ${montantFormate} FCFA</td>
                    <td class="p-4 text-xs font-medium uppercase text-gray-500">${tx.type_transaction}</td>
                    <td class="p-4 text-gray-500">${dateFormatee}</td>
                    <td class="p-4 text-center">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full ${tx.statut === 'complete' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'} uppercase">
                            ${tx.statut === 'complete' ? 'Complété' : tx.statut}
                        </span>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
            lucide.createIcons();
        })
        .catch(error => {
            console.error("Erreur historique :", error);
            tableBody.innerHTML = `<tr><td colspan="5" class="p-4 text-center text-red-500">Erreur de chargement.</td></tr>`;
        });
}

// Fonction pour déclencher le tirage au sort d'une tontine [ADMIN]
function lancerTirage(id) {
    if (!confirm("Voulez-vous lancer le tirage au sort pour ce groupe ? Cette action est irréversible et sélectionnera un bénéficiaire.")) {
        return;
    }

    fetch("api/effectuer_tirage.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ tontine_id: id })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert(`🎉 FÉLICITATIONS !\n\n${result.message}\nMontant remporté : ${parseFloat(result.montant).toLocaleString('fr-FR')} FCFA`);
            loadAdminTontinesTirages(); 
        } else {
            alert("Info : " + result.message);
        }
    })
    .catch(error => {
        console.error("Erreur de tirage :", error);
        alert("Erreur réseau lors du tirage.");
    });
}

// Fonction exclusive Admin : Supprimer définitivement une tontine et ses dépendances
function supprimerTontine(id) {
    if (!confirm("⚠️ ATTENTION !\n\nSupprimer cette tontine effacera définitivement toutes les adhésions et l'historique des cotisations liés.\n\nConfirmer l'action ?")) return;

    fetch("api/delete_tontine.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ tontine_id: id })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert("🗑️ " + result.message);
            loadAdminTontinesDashboard(); // Rechargement instantané du tableau
        } else {
            alert("Erreur : " + result.message);
        }
    })
    .catch(error => {
        console.error("Erreur réseau suppression :", error);
        alert("Erreur de communication avec l'API.");
    });
}

// =======================================================
// 🔐 FONCTIONS AJOUTÉES : SÉCURITÉ & VALIDATION DES PAIEMENTS
// =======================================================

// 1. Charger la liste des cotisations en attente de vérification bancaire/virement
async function chargerTransactionsAttente() {
    const listeAttente = document.getElementById('liste-attente');
    if (!listeAttente) return; // Si la section HTML n'existe pas sur la vue courante, on stoppe

    try {
        const response = await fetch('api/get_transactions_attente.php');
        const data = await response.json();

        if (data.success) {
            listeAttente.innerHTML = ''; 

            if (data.transactions.length === 0) {
                listeAttente.innerHTML = `
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-400 italic bg-gray-50/50">
                            Aucune cotisation en attente de validation.
                        </td>
                    </tr>`;
                return;
            }

            // Boucle de génération des lignes de transaction à valider
            data.transactions.forEach(t => {
                const row = document.createElement('tr');
                row.className = "border-b border-gray-100 hover:bg-gray-50/80 transition text-gray-700 text-sm";
                row.innerHTML = `
                    <td class="p-4 font-semibold text-gray-900">${t.membre_nom}</td>
                    <td class="p-4 text-gray-600">${t.tontine_nom}</td>
                    <td class="p-4 font-bold text-indigo-600">${Number(t.montant).toLocaleString('fr-FR')} FCFA</td>
                    <td class="p-4 flex space-x-2 justify-start items-center">
                        <button onclick="traiterPaiement(${t.transaction_id}, 'valider')" 
                                class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-xl transition shadow-sm">
                            ✅ Valider
                        </button>
                        <button onclick="traiterPaiement(${t.transaction_id}, 'refuser')" 
                                class="bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold px-3 py-1.5 rounded-xl transition shadow-sm">
                            ❌ Refuser
                        </button>
                    </td>
                `;
                listeAttente.appendChild(row);
            });
        } else {
            console.error("Erreur API validations : " + data.message);
        }
    } catch (error) {
        console.error("Erreur réseau récupération transactions :", error);
    }
}

// 2. Traiter définitivement un paiement (Accepter ou Rejeter)
async function traiterPaiement(transactionId, action) {
    const verbe = action === 'valider' ? 'ACCEPTER' : 'REFUSER';
    if (!confirm(`Êtes-vous sûr de vouloir ${verbe} ce versement ?`)) return;

    try {
        const response = await fetch('api/valider_transaction.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ transaction_id: transactionId, action: action })
        });
        
        const data = await response.json();

        if (data.success) {
            alert("Succès : " + data.message);
            chargerTransactionsAttente(); // Rafraîchit immédiatement la liste de validation
            loadStats(); // Met à jour instantanément les compteurs de la plateforme (Total Épargné)
        } else {
            alert("Erreur traitement : " + data.message);
        }
    } catch (error) {
        alert("Erreur système : Impossible de joindre l'API de validation.");
    }
}
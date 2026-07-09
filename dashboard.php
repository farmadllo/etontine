<?php
// On démarre la session pour récupérer les infos de l'utilisateur connecté
session_start();

// SÉCURITÉ : Si l'utilisateur n'est pas connecté, on le redirige vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Récupération sécurisée du rôle (par défaut : membre)
$role = $_SESSION['user_role'] ?? 'membre';
$nom_utilisateur = $_SESSION['user_nom'] ?? 'Utilisateur';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Tontine - Tableau de bord</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        
        <div class="w-64 bg-indigo-950 text-white flex flex-col justify-between hidden md:flex">
            <div>
                <div class="p-5 text-2xl font-black tracking-wider border-b border-indigo-900 flex items-center space-x-2">
                    <span>💰</span>
                    <span>e-Tontine</span>
                </div>
                
                <nav class="p-4 space-y-2" id="sidebar-menu">
                    <?php if ($role === 'membre'): ?>
                        <p class="text-[10px] text-indigo-300 font-bold uppercase tracking-widest px-3 mb-2">Espace Investisseur</p>
                        
                        <a href="javascript:void(0);" id="link-dashboard" onclick="switchView('dashboard')" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl bg-indigo-800 text-white font-medium transition">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                            <span>Tableau de bord</span>
                        </a>
                        <a href="javascript:void(0);" id="link-mes-groupes" onclick="switchView('mes-groupes')" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl text-indigo-200 hover:bg-indigo-900 hover:text-white transition font-medium">
                            <i data-lucide="users" class="w-5 h-5"></i>
                            <span>Mes Groupes</span>
                        </a>
                        <a href="javascript:void(0);" id="link-transactions" onclick="switchView('transactions')" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl text-indigo-200 hover:bg-indigo-900 hover:text-white transition font-medium">
                            <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
                            <span>Transactions</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($role === 'admin'): ?>
                        <p class="text-[10px] text-amber-400 font-bold uppercase tracking-widest px-3 mb-2">Espace Secrétariat 🛡️</p>
                        
                        <a href="javascript:void(0);" id="link-admin-dashboard" onclick="switchView('admin-dashboard')" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl bg-amber-600 text-white font-medium transition shadow-md">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                            <span>Supervision Générale</span>
                        </a>
                        <a href="tirages.php" id="link-admin-tontines" class="flex items-center space-x-3 p-3 rounded-xl text-amber-200 hover:bg-indigo-900 hover:text-white transition font-medium">
                            <i data-lucide="dices" class="w-5 h-5"></i>
                            <span>Gestion des Tirages</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="p-4 border-t border-indigo-900 bg-indigo-950/50 flex items-center justify-between">
                <div class="truncate pr-2">
                    <p class="text-xs <?php echo $role === 'admin' ? 'text-amber-400 font-bold' : 'text-indigo-300'; ?> capitalize"><?php echo $role; ?></p>
                    <p class="font-bold text-sm truncate"><?php echo htmlspecialchars($nom_utilisateur); ?></p>
                </div>
                <a href="logout.php" title="Se déconnecter" class="p-2 bg-indigo-900 hover:bg-red-900 rounded-lg text-indigo-200 hover:text-white transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </a>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-y-auto">
            
            <header class="bg-white border-b border-gray-200 p-4 flex justify-between items-center shadow-sm sticky top-0 z-10">
                <div class="flex items-center space-x-3">
                    <span class="text-gray-400 font-medium hidden md:inline">Dashboard</span>
                    <span class="text-gray-300 hidden md:inline">/</span>
                    <h1 class="text-lg font-bold text-gray-800" id="page-title">Vue Globale</h1>
                </div>
                
                <?php if ($role === 'admin'): ?>
                    <button onclick="toggleModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl transition shadow-md flex items-center space-x-2 text-sm">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Créer une tontine</span>
                    </button>
                <?php endif; ?>
            </header>

            <main class="p-6 space-y-6">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Épargné</p>
                            <p class="text-2xl font-black text-gray-900 mt-1" id="total-epargne-badge">0 FCFA</p>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                            <i data-lucide="wallet" class="w-6 h-6"></i>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider" id="stat-card-2-title">Mes Cotisations</p>
                            <p class="text-2xl font-black text-gray-900 mt-1" id="mes-cotisations-badge">0 FCFA</p>
                        </div>
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                            <i data-lucide="arrow-up-right" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Groupes Actifs</p>
                            <p class="text-2xl font-black text-gray-900 mt-1" id="active-tontines-count">0</p>
                        </div>
                        <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                            <i data-lucide="users" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>

                <?php if ($role === 'admin'): ?>
                <div id="section-admin-validation" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hidden">
                    <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-amber-50/30">
                        <h3 class="font-bold text-gray-800">🛡️ Bureau de validation : Cotisations en attente</h3>
                        <span class="text-xs font-semibold text-amber-700 bg-amber-100 px-2.5 py-1 rounded-full">Action requise</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-bold border-b border-gray-100 tracking-wider">
                                    <th class="p-4">Membre</th>
                                    <th class="p-4">Groupe de Tontine</th>
                                    <th class="p-4">Montant Déposé</th>
                                    <th class="p-4">Statut</th>
                                    <th class="p-4 text-center">Décision</th>
                                </tr>
                            </thead>
                            <tbody id="transactions-table-body" class="text-gray-600 text-sm divide-y divide-gray-100">
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <div id="section-liste-tontines" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hidden">
                    <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h3 class="font-bold text-gray-800">Tontines disponibles sur la plateforme</h3>
                        <span class="text-xs font-medium text-gray-500 bg-gray-200 px-2.5 py-1 rounded-full">Mise à jour en temps réel</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-bold border-b border-gray-100 tracking-wider">
                                    <th class="p-4">Nom de la Tontine</th>
                                    <th class="p-4">Cotisation</th>
                                    <th class="p-4">Fréquence</th>
                                    <th class="p-4">Statut</th>
                                    <th class="p-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tontines-table-body" class="text-gray-600 text-sm divide-y divide-gray-100">
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="section-mes-groupes" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hidden">
                    <div class="p-5 border-b border-gray-100 bg-indigo-50/30">
                        <h3 class="font-bold text-gray-800">💼 Mes Groupes de Tontine Actifs</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-bold border-b border-gray-100 tracking-wider">
                                    <th class="p-4">Nom de la Tontine</th>
                                    <th class="p-4">Ma Cotisation</th>
                                    <th class="p-4">Fréquence</th>
                                    <th class="p-4 text-center">Action de Paiement</th>
                                </tr>
                            </thead>
                            <tbody id="mes-groupes-table-body" class="text-gray-600 text-sm divide-y divide-gray-100">
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="section-mes-transactions" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hidden">
                    <div class="p-5 border-b border-gray-100 bg-emerald-50/20">
                        <h3 class="font-bold text-gray-800">📊 Mon Historique Personnel de Transactions</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-bold border-b border-gray-100 tracking-wider">
                                    <th class="p-4">Date & Heure</th>
                                    <th class="p-4">Groupe de Tontine</th>
                                    <th class="p-4">Montant Transféré</th>
                                    <th class="p-4">État du Paiement</th>
                                </tr>
                            </thead>
                            <tbody id="mes-transactions-table-body" class="text-gray-600 text-sm divide-y divide-gray-100">
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <div id="tontineModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform scale-95 transition-transform duration-300">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="text-lg font-bold text-gray-800">Créer une nouvelle Tontine</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form id="createTontineForm" class="space-y-4 mt-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Titre / Nom du groupe</label>
                    <input type="text" id="titre" required placeholder="Ex: Tontine Famille 2026" 
                           class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Montant de la cotisation (FCFA)</label>
                    <input type="number" id="montant" required placeholder="Ex: 25000" 
                           class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Fréquence des versements</label>
                    <select id="frequence" class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="journalier">Journalier</option>
                        <option value="hebdomadaire">Hebdomadaire</option>
                        <option value="mensuel" selected>Mensuel</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700">Date de début</label>
                    <input type="date" id="date_debut" required 
                           class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="pt-2 flex space-x-3">
                    <button type="button" onclick="toggleModal()" class="w-1/2 border border-gray-300 text-gray-700 p-2.5 rounded-xl font-medium hover:bg-gray-50 transition">Annuler</button>
                    <button type="submit" class="w-1/2 bg-indigo-600 text-white p-2.5 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const USER_ROLE = "<?php echo $role; ?>";
        
        document.addEventListener("DOMContentLoaded", () => {
            lucide.createIcons();
            
            if (USER_ROLE === 'admin') {
                switchView('admin-dashboard');
            } else {
                switchView('dashboard');
            }

            const createForm = document.getElementById('createTontineForm');
            if (createForm) {
                createForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const payload = {
                        titre: document.getElementById('titre').value,
                        montant: document.getElementById('montant').value,
                        frequence: document.getElementById('frequence').value,
                        date_debut: document.getElementById('date_debut').value
                    };

                    fetch('api/create_tontine.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            toggleModal();
                            createForm.reset();
                            fetchTontines(); 
                            fetchDashboardStats(); 
                        }
                    })
                    .catch(error => alert("Erreur technique lors de la création."));
                });
            }
        });

        function fetchDashboardStats() {
            fetch('api/get_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('total-epargne-badge').innerText = parseFloat(data.stats.total_global).toLocaleString() + " FCFA";
                        const badgeStats2 = document.getElementById('mes-cotisations-badge');
                        if (USER_ROLE === 'admin') {
                            badgeStats2.innerText = data.stats.attente_validation + " en attente";
                        } else {
                            badgeStats2.innerText = parseFloat(data.stats.mes_cotisations).toLocaleString() + " FCFA";
                        }
                        document.getElementById('active-tontines-count').innerText = data.stats.groupes_actifs;
                    }
                })
                .catch(error => console.error("Erreur stats:", error));
        }

        function switchView(view) {
            const pageTitle = document.getElementById('page-title');
            fetchDashboardStats();
            
            // On cache TOUTES les sections par défaut
            document.getElementById('section-liste-tontines').classList.add('hidden');
            document.getElementById('section-mes-groupes').classList.add('hidden');
            document.getElementById('section-mes-transactions').classList.add('hidden');
            const adminVal = document.getElementById('section-admin-validation');
            if (adminVal) adminVal.classList.add('hidden');

            // Reset visuel des classes de la Sidebar
            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.classList.remove('bg-indigo-800', 'bg-amber-600', 'text-white');
                link.classList.add('text-indigo-200');
            });

            // Affichage ciblé selon le bouton cliqué
            if (view === 'admin-dashboard') {
                pageTitle.innerText = "Supervision Générale";
                document.getElementById('stat-card-2-title').innerText = "Attente Validation";
                if(adminVal) adminVal.classList.remove('hidden');
                document.getElementById('section-liste-tontines').classList.remove('hidden');
                document.getElementById('link-admin-dashboard').classList.add('bg-amber-600', 'text-white');
                fetchTransactionsEnAttente();
                fetchTontines();
            } 
            else if (view === 'dashboard') {
                pageTitle.innerText = "Vue Globale";
                document.getElementById('stat-card-2-title').innerText = "Mes Cotisations";
                document.getElementById('section-liste-tontines').classList.remove('hidden');
                document.getElementById('link-dashboard').classList.add('bg-indigo-800', 'text-white');
                fetchTontines();
            }
            else if (view === 'mes-groupes') {
                pageTitle.innerText = "Mes Groupes Rejoins";
                document.getElementById('section-mes-groupes').classList.remove('hidden');
                document.getElementById('link-mes-groupes').classList.add('bg-indigo-800', 'text-white');
                fetchMesGroupes();
            }
            else if (view === 'transactions') {
                pageTitle.innerText = "Mon Historique Financier";
                document.getElementById('section-mes-transactions').classList.remove('hidden');
                document.getElementById('link-transactions').classList.add('bg-indigo-800', 'text-white');
                fetchMesTransactions();
            }
        }

        function fetchTontines() {
            const tbody = document.getElementById('tontines-table-body');
            tbody.innerHTML = `<tr><td colspan="5" class="p-8 text-center text-gray-400">Chargement...</td></tr>`;

            fetch('api/get_tontines.php')
                .then(response => response.json())
                .then(data => {
                    const tontines = data.tontines || data.data || [];

                    if (!data.success) {
                        tbody.innerHTML = `<tr><td colspan="5" class="p-8 text-center text-red-500">${data.message}</td></tr>`;
                        return;
                    }
                    if (tontines.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="5" class="p-8 text-center text-gray-400">Aucune tontine disponible.</td></tr>`;
                        return;
                    }
                    
                    tbody.innerHTML = "";
                    tontines.forEach(t => {
                        const montant = t.montant_cotisation || t.montant || 0;
                        
                        let boutonAction = "";
                        if (USER_ROLE === 'admin') {
                            boutonAction = `
                                <div class="flex items-center justify-center space-x-3">
                                    <span class="text-xs text-amber-600 font-semibold bg-amber-50 px-2 py-1 rounded border border-amber-200">Géré</span>
                                    <button onclick="supprimerTontine(${t.id})" 
                                            class="bg-red-50 hover:bg-red-600 text-red-600 hover:text-white px-2 py-1.5 rounded-lg border border-red-200 transition flex items-center space-x-1" 
                                            title="Supprimer définitivement">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span class="text-xs font-bold">Supprimer</span>
                                    </button>
                                </div>
                            `;
                        } else {
                            if (parseInt(t.deja_rejoint) === 1) {
                                if (parseInt(t.deja_cotise) === 1) {
                                    boutonAction = `
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-lg bg-gray-100 text-gray-500 border border-gray-200 flex items-center justify-center space-x-1">
                                            <span>✅ À jour ce mois</span>
                                        </span>
                                    `;
                                } else {
                                    boutonAction = `<button onclick="cotiserTontine(${t.id}, ${montant})" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">💰 Cotiser</button>`;
                                }
                            } else {
                                boutonAction = `<button onclick="rejoindreTontine(${t.id})" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">Rejoindre</button>`;
                            }
                        }

                        tbody.innerHTML += `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-semibold text-gray-800">${t.titre}</td>
                                <td class="p-4 font-bold text-indigo-950">${parseFloat(montant).toLocaleString()} FCFA</td>
                                <td class="p-4 capitalize text-gray-600">${t.frequence}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">🟢 Active</span>
                                </td>
                                <td class="p-4 text-center">${boutonAction}</td>
                            </tr>
                        `;
                    });
                    lucide.createIcons();
                });
        }

        function fetchMesGroupes() {
            const tbody = document.getElementById('mes-groupes-table-body');
            tbody.innerHTML = `<tr><td colspan="4" class="p-8 text-center text-gray-400">Chargement de vos groupes...</td></tr>`;

            fetch('api/get_tontines.php')
                .then(response => response.json())
                .then(data => {
                    const tontines = data.tontines || [];
                    const mesGroupes = tontines.filter(t => parseInt(t.deja_rejoint) === 1);

                    if (mesGroupes.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="4" class="p-8 text-center text-gray-400">Vous n'avez rejoint aucun groupe pour le moment. Go dans "Tableau de bord" !</td></tr>`;
                        return;
                    }

                    tbody.innerHTML = "";
                    mesGroupes.forEach(g => {
                        const montant = g.montant_cotisation || g.montant || 0;
                        let boutonAction = "";

                        if (parseInt(g.deja_cotise) === 1) {
                            boutonAction = `<span class="text-xs font-bold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">✓ Cotisation Réglée</span>`;
                        } else {
                            boutonAction = `<button onclick="cotiserTontine(${g.id}, ${montant})" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">💰 Verser ma cotisation</button>`;
                        }

                        tbody.innerHTML += `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-semibold text-gray-800">${g.titre}</td>
                                <td class="p-4 font-bold text-indigo-900">${parseFloat(montant).toLocaleString()} FCFA</td>
                                <td class="p-4 capitalize text-gray-600">${g.frequence}</td>
                                <td class="p-4 text-center">${boutonAction}</td>
                            </tr>
                        `;
                    });
                });
        }

        function fetchMesTransactions() {
            const tbody = document.getElementById('mes-transactions-table-body');
            tbody.innerHTML = `<tr><td colspan="4" class="p-8 text-center text-gray-400">Chargement de vos paiements...</td></tr>`;

            // 🔥 APPEL DU BON FICHIER CORRIGÉ ICI :
            fetch('api/get_transactions.php')
                .then(response => response.json())
                .then(data => {
                    if (!data.success || data.transactions.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="4" class="p-8 text-center text-gray-400">Aucune transaction enregistrée.</td></tr>`;
                        return;
                    }

                    tbody.innerHTML = "";
                    data.transactions.forEach(t => {
                        let statutBadge = "";
                        if (t.statut === 'valide') {
                            statutBadge = `<span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">🟢 Validé</span>`;
                        } else if (t.statut === 'en attente') {
                            statutBadge = `<span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800 border border-amber-200">⚠️ En attente</span>`;
                        } else {
                            statutBadge = `<span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 border border-red-200">🔴 Refusé</span>`;
                        }

                        tbody.innerHTML += `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 text-gray-500">${t.date_transaction}</td>
                                <td class="p-4 font-semibold text-gray-800">${t.tontine_nom}</td>
                                <td class="p-4 font-bold text-gray-900">${parseFloat(t.montant).toLocaleString()} FCFA</td>
                                <td class="p-4">${statutBadge}</td>
                            </tr>
                        `;
                    });
                });
        }

        function supprimerTontine(tontineId) {
            if (!confirm("⚠️ Êtes-vous sûr de vouloir supprimer définitivement cette tontine ainsi que son historique ?")) {
                return;
            }
            fetch('api/delete-tontine.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ tontine_id: tontineId })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) { fetchTontines(); fetchDashboardStats(); }
            });
        }

        function rejoindreTontine(tontineId) {
            fetch('api/rejoindre_tontine.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ tontine_id: tontineId })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) { fetchTontines(); fetchDashboardStats(); }
            });
        }

        function cotiserTontine(tontineId, montant) {
            fetch('api/cotiser.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ tontine_id: tontineId, montant: montant })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) { 
                    fetchTontines(); 
                    fetchDashboardStats();
                    if(document.getElementById('section-mes-groupes').classList.contains('hidden') === false) fetchMesGroupes();
                }
            });
        }

        function fetchTransactionsEnAttente() {
            const tbody = document.getElementById('transactions-table-body');
            if(!tbody) return;

            fetch('api/get_transactions_attente.php')
                .then(response => response.json())
                .then(data => {
                    if (!data.success || data.transactions.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="5" class="p-8 text-center text-emerald-600">🎉 Aucun paiement en attente !</td></tr>`;
                        return;
                    }
                    tbody.innerHTML = "";
                    data.transactions.forEach(t => {
                        tbody.innerHTML += `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4">${t.membre_nom}</td>
                                <td class="p-4">${t.tontine_nom}</td>
                                <td class="p-4 font-bold">${parseFloat(t.montant).toLocaleString()} FCFA</td>
                                <td class="p-4"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800">⚠️ En attente</span></td>
                                <td class="p-4 text-center space-x-2">
                                    <button onclick="traiterPaiement(${t.transaction_id}, 'valider')" class="bg-emerald-600 text-white text-xs px-2 py-1 rounded">Valider</button>
                                    <button onclick="traiterPaiement(${t.transaction_id}, 'refuser')" class="bg-red-600 text-white text-xs px-2 py-1 rounded">Refuser</button>
                                </td>
                            </tr>
                        `;
                    });
                });
        }

        function traiterPaiement(transactionId, action) {
            fetch('api/valider_transactions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ transaction_id: transactionId, action: action })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) { fetchTransactionsEnAttente(); fetchDashboardStats(); }
            });
        }

        function toggleModal() {
            const modal = document.getElementById('tontineModal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => { modal.classList.remove('opacity-0'); }, 50);
            } else {
                modal.classList.add('opacity-0');
                setTimeout(() => modal.classList.add('hidden'), 300);
            }
        }
    </script>
</body>
</html>
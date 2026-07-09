<?php
session_start();

// SÉCURITÉ : Uniquement pour l'admin
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

require_once 'config/db.php';

$nom_utilisateur = $_SESSION['user_nom'] ?? 'Admin';
$role = $_SESSION['user_role'] ?? 'admin';

// On récupère les tontines pour le sélecteur du tirage
try {
    $stmt = $pdo->query("SELECT id, titre, montant_cotisation FROM tontines ORDER BY titre ASC");
    $tontines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $tontines = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Tontine - Gestion des Tirages</title>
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
                
                <nav class="p-4 space-y-2">
                    <p class="text-[10px] text-amber-400 font-bold uppercase tracking-widest px-3 mb-2">Espace Secrétariat 🛡️</p>
                    
                    <a href="dashboard.php" class="flex items-center space-x-3 p-3 rounded-xl text-indigo-200 hover:bg-indigo-900 hover:text-white transition font-medium">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                        <span>Supervision Générale</span>
                    </a>
                    <a href="tirages.php" class="flex items-center space-x-3 p-3 rounded-xl bg-amber-600 text-white font-medium transition shadow-md">
                        <i data-lucide="dices" class="w-5 h-5"></i>
                        <span>Gestion des Tirages</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-indigo-900 bg-indigo-950/50 flex items-center justify-between">
                <div class="truncate pr-2">
                    <p class="text-xs text-amber-400 font-bold capitalize"><?php echo $role; ?></p>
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
                    <span class="text-gray-400 font-medium hidden md:inline">Administration</span>
                    <span class="text-gray-300 hidden md:inline">/</span>
                    <h1 class="text-lg font-bold text-gray-800">Gestion des Tirages</h1>
                </div>
            </header>

            <main class="p-6 space-y-6">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-1">
                        <h3 class="font-bold text-gray-800 text-lg mb-4 flex items-center space-x-2">
                            <i data-lucide="play-circle" class="text-indigo-600 w-5 h-5"></i>
                            <span>Lancer un tirage</span>
                        </h3>
                        
                        <form id="formLancerTirage" class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Sélectionner le groupe</label>
                                <select id="tontine_id" required class="w-full mt-1 p-2.5 border border-gray-300 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                                    <option value="">-- Choisir une tontine --</option>
                                    <?php foreach ($tontines as $t): ?>
                                        <option value="<?php echo $t['id']; ?>">
                                            <?php echo htmlspecialchars($t['titre']); ?> (<?php echo number_format($t['montant_cotisation'], 0, ',', ' '); ?> F)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-xl font-bold transition shadow-md flex items-center justify-center space-x-2">
                                <i data-lucide="dices" class="w-5 h-5"></i>
                                <span>Effectuer le tirage au sort</span>
                            </button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2 flex flex-col justify-center items-center text-center min-h-[250px]">
                        <div id="resultat-tirage-placeholder" class="space-y-3">
                            <div class="p-4 bg-indigo-50 text-indigo-600 rounded-full inline-block animate-bounce">
                                <i data-lucide="sparkles" class="w-8 h-8"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Sélectionnez une tontine et lancez le tirage pour désigner le bénéficiaire du tour actuel.</p>
                        </div>
                        
                        <div id="resultat-tirage-gagnant" class="hidden space-y-4">
                            <span class="text-xs font-bold uppercase tracking-widest bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">🎉 Heureux Gagnant !</span>
                            <h2 class="text-3xl font-black text-gray-900" id="gagnant-nom">...</h2>
                            <p class="text-sm text-gray-500">Remporte la somme de : <span class="font-bold text-indigo-600" id="gagnant-montant">0 FCFA</span></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h3 class="font-bold text-gray-800">📜 Historique des tirages récents</h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-bold border-b border-gray-100 tracking-wider">
                                    <th class="p-4">Groupe</th>
                                    <th class="p-4">Bénéficiaire</th>
                                    <th class="p-4">Montant Perçu</th>
                                    <th class="p-4">Date du Tirage</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm divide-y divide-gray-100" id="historique-tirages-body">
                                <tr>
                                    <td colspan="4" class="p-6 text-center text-gray-400">Aucun tirage enregistré pour le moment.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            lucide.createIcons();

            const form = document.getElementById('formLancerTirage');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const tontineId = document.getElementById('tontine_id').value;
                if(!tontineId) return;

                const placeholder = document.getElementById('resultat-tirage-placeholder');
                const gagneSection = document.getElementById('resultat-tirage-gagnant');
                
                // 1. Animation pendant que le serveur calcule le tirage
                placeholder.innerHTML = `
                    <div class="flex flex-col items-center space-y-2">
                        <i data-lucide="loader-2" class="w-8 h-8 text-indigo-600 animate-spin"></i>
                        <p class="text-indigo-600 font-bold animate-pulse">Sélection aléatoire du bénéficiaire en cours...</p>
                    </div>
                `;
                lucide.createIcons();
                gagneSection.classList.add('hidden');

                // 2. Appel RÉEL à ton fichier PHP effectuer_tirage.php
                fetch('api/effectuer_tirage.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ tontine_id: tontineId })
                })
                .then(response => response.json())
                .then(data => {
                    placeholder.classList.add('hidden');
                    
                    if (data.success) {
                        // 3. Affichage du vrai gagnant
                        gagneSection.classList.remove('hidden');
                        document.getElementById('gagnant-nom').innerText = data.gagnant;
                        document.getElementById('gagnant-montant').innerText = parseFloat(data.montant).toLocaleString() + " FCFA";
                        
                        // 4. Ajout dans l'historique visuel
                        const historique = document.getElementById('historique-tirages-body');
                        const selectEl = document.getElementById('tontine_id');
                        const tontineNom = selectEl.options[selectEl.selectedIndex].text;
                        
                        if (historique.innerText.includes("Aucun tirage")) {
                            historique.innerHTML = "";
                        }

                        historique.innerHTML = `
                            <tr class="hover:bg-gray-50 transition font-medium">
                                <td class="p-4 text-gray-800">${tontineNom}</td>
                                <td class="p-4 text-emerald-700">👤 ${data.gagnant}</td>
                                <td class="p-4 font-bold text-indigo-950">${parseFloat(data.montant).toLocaleString()} FCFA</td>
                                <td class="p-4 text-gray-500">${new Date().toLocaleDateString('fr-FR')}</td>
                            </tr>
                        ` + historique.innerHTML;

                    } else {
                        // Si la cagnotte est vide ou erreur
                        alert(data.message);
                        
                        placeholder.innerHTML = `
                            <div class="p-4 bg-indigo-50 text-indigo-600 rounded-full inline-block">
                                <i data-lucide="sparkles" class="w-8 h-8"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Sélectionnez une tontine et lancez le tirage pour désigner le bénéficiaire du tour actuel.</p>
                        `;
                        placeholder.classList.remove('hidden');
                    }
                    lucide.createIcons();
                })
                .catch(error => {
                    alert("Erreur technique lors de la communication avec l'API de tirage.");
                    console.error("Erreur :", error);
                });
            });
        });
    </script>
</body>
</html>
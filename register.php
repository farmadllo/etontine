<?php
// On inclut notre fichier de connexion à la base de données
require_once 'config/db.php';

$message = ""; // Cette variable servira à afficher les alertes (succès ou erreur)

// On vérifie si l'utilisateur a cliqué sur le bouton de soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sécurisation des données reçues pour éviter les failles XSS et injections
    $nom = strip_tags(trim($_POST['nom']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $telephone = strip_tags(trim($_POST['telephone']));
    $password = $_POST['password'];

    // On vérifie que tous les champs sont bien remplis et valides
    if (!empty($nom) && $email && !empty($telephone) && !empty($password)) {
        
        // Sécurité cruciale : On hache le mot de passe avant de l'envoyer en BDD
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        try {
            // Préparation de la requête SQL (protection contre les injections SQL)
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, telephone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $telephone, $hashed_password]);
            
            // Message de succès stylisé
            $message = "
                <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                    <strong class='font-bold'>Succès !</strong>
                    <span class='block sm:inline'> Votre compte a été créé. <a href='login.php' class='underline font-semibold text-green-800 hover:text-green-950'>Connectez-vous ici</a></span>
                </div>";
        } catch (PDOException $e) {
            // Gestion du doublon (si l'email ou le téléphone existe déjà)
            if ($e->getCode() == 23000) { 
                $message = "
                    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                        <strong class='font-bold'>Erreur :</strong>
                        <span class='block sm:inline'> Cet email ou numéro de téléphone est déjà associé à un compte.</span>
                    </div>";
            } else {
                $message = "
                    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                        <strong class='font-bold'>Erreur :</strong>
                        <span class='block sm:inline'> Un problème technique est survenu lors de l'inscription.</span>
                    </div>";
            }
        }
    } else {
        $message = "
            <div class='bg-amber-100 border border-amber-400 text-amber-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                <strong class='font-bold'>Attention :</strong>
                <span class='block sm:inline'> Veuillez remplir tous les champs correctement (et fournir un email valide).</span>
            </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Tontine - Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="text-center mb-8">
            <span class="text-4xl">💰</span>
            <h2 class="text-3xl font-extrabold text-indigo-950 mt-2">Rejoindre e-Tontine</h2>
            <p class="text-sm text-gray-500 mt-1">Gérez vos épargnes et cotisations en toute sécurité</p>
        </div>
        
        <?php echo $message; ?>

        <form action="register.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Nom complet</label>
                <input type="text" name="nom" required placeholder="Ex: Jean Dupont" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700">Adresse Email</label>
                <input type="email" name="email" required placeholder="exemple@mail.com" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700">Numéro de Téléphone</label>
                <input type="tel" name="telephone" required placeholder="Ex: +221 77..." 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700">Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm">
            </div>

            <button type="submit" 
                    class="w-full bg-indigo-900 text-white p-3.5 rounded-xl font-bold hover:bg-indigo-950 transition duration-200 transform active:scale-[0.98] shadow-md">
                Créer mon compte
            </button>
        </form>
        
        <div class="text-center mt-6 pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-600">Déjà inscrit ? <a href="login.php" class="text-indigo-600 hover:underline font-semibold">Connectez-vous</a></p>
        </div>
    </div>

</body>
</html>
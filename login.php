<?php
// On active les sessions pour pouvoir connecter l'utilisateur
session_start();

// Si l'utilisateur est déjà connecté, on le redirige directement vers le tableau de bord
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'config/db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    if ($email && !empty($password)) {
        try {
            // On cherche l'utilisateur par son email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Si l'utilisateur existe, on vérifie son mot de passe haché
            if ($user && password_verify($password, $user['password'])) {
                
                // On stocke les informations importantes de l'utilisateur en session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_role'] = $user['role'];

                // Redirection vers le tableau de bord (dashboard)
                header("Location: dashboard.php");
                exit;

            } else {
                // Erreur d'identifiants
                $message = "
                    <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                        <strong class='font-bold'>Erreur :</strong>
                        <span class='block sm:inline'> Email ou mot de passe incorrect.</span>
                    </div>";
            }
        } catch (PDOException $e) {
            $message = "
                <div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                    <strong class='font-bold'>Erreur :</strong>
                    <span class='block sm:inline'> Une erreur technique est survenue.</span>
                </div>";
        }
    } else {
        $message = "
            <div class='bg-amber-100 border border-amber-400 text-amber-700 px-4 py-3 rounded-lg relative mb-4' role='alert'>
                <strong class='font-bold'>Attention :</strong>
                <span class='block sm:inline'> Veuillez remplir tous les champs correctement.</span>
            </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Tontine - Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="text-center mb-8">
            <span class="text-4xl">🔐</span>
            <h2 class="text-3xl font-extrabold text-indigo-950 mt-2">Connexion</h2>
            <p class="text-sm text-gray-500 mt-1">Accédez à votre espace e-Tontine</p>
        </div>
        
        <?php echo $message; ?>

        <form action="login.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700">Adresse Email</label>
                <input type="email" name="email" required placeholder="exemple@mail.com" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700">Mot de passe</label>
                <input type="password" name="password" required placeholder="••••••••" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm">
            </div>

            <button type="submit" 
                    class="w-full bg-indigo-900 text-white p-3.5 rounded-xl font-bold hover:bg-indigo-950 transition duration-200 transform active:scale-[0.98] shadow-md">
                Se connecter
            </button>
        </form>
        
        <div class="text-center mt-6 pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-600">Nouveau sur la plateforme ? <a href="register.php" class="text-indigo-600 hover:underline font-semibold">Créez un compte</a></p>
        </div>
    </div>

</body>
</html>
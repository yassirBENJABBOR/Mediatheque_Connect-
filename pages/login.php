<?php

require_once "../config/db.php";
require_once "../functions/auth.php";

if (isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
 


    if (empty($username) || empty($password)) {
        $erreur = 'username ou mot de passe invalide.';
    } else {
        $stmt = $pdo->prepare('SELECT ID_utilisateur, nom, email, password, role FROM Utilisateurs WHERE nom = :username');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['ID_utilisateur'] = $user['ID_utilisateur'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: ../index.php');
            exit;
        } else {
            $erreur = 'username ou mot de passe incorrect.';
        }
    }
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-slate-800 text-center mb-2">Médiathèque</h1>
        <p class="text-sm text-slate-500 text-center mb-6">Connectez-vous à votre espace</p>

        <form method="POST" action="" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1">username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="admin"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <?php if ($erreur !== ''): ?>
                <div class="bg-red-100 text-red-700 text-sm rounded-lg p-3 mb-4">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition"
            >
                Se connecter
            </button>
        </form>
    </div>

</body>
</html>





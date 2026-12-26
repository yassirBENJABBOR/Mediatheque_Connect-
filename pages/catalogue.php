<?php

require_once "../functions/auth.php";
require_once "../config/db.php";

requireLogin();

$username = $_SESSION['user_nom'] ?? 'Utilisateur';


$recherche = trim($_GET['search'] ?? '');

if($recherche !=''){
    $like = '%'. $recherche .'%';
    $stmt = $pdo->prepare('SELECT * FROM ouvrages WHERE titre LIKE :s1 OR auteur LIKE :s2');
    $stmt->execute(['s1'=>$like, 's2' => $like]);
}else{
    $stmt = $pdo->prepare('SELECT * FROM Ouvrages ORDER BY annee_publier DESC');
    $stmt->execute();
}
$ouvrages = $stmt->fetchAll();



$erreur =''; 

if($_SERVER["REQUEST_METHOD"] === "POST"){

        $action = $_POST['action'] ?? '';
        $id = filter_input(INPUT_POST, 'ID_ouvrage', FILTER_VALIDATE_INT);
        if($action === "supprimer"){


            SuprimerOuvrage($pdo, $id);
            $erreur ='ouvrage supprimer avec succer';
        }
}



?>






<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

    <nav class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="../index.php" class="text-xl font-bold text-blue-600">
                    Médiathèque
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="../index.php" class="hover:text-blue-600 transition">Dashboard</a>
                    <a href="catalogue.php" class="text-blue-600 font-semibold">Catalogue</a>
                    <a href="ouvrage_form.php" class="hover:text-blue-600 transition">Ajouter un ouvrage</a>
                    <a href="prets.php" class="hover:text-blue-600 transition">Prêts &amp; Retours</a>
                </div>
            </div>

            <a
                href="logout.php"
                class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition"
            >
                Déconnexion
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Catalogue des ouvrages</h1>
                <p class="text-sm text-slate-500 mt-1">Consultez, recherchez et gérez les livres de la médiathèque.</p>
            </div>
            <a
                href="ouvrage_form.php"
                class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition text-center"
            >
                + Ajouter un ouvrage
            </a>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm font-medium rounded-lg px-4 py-3">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php
                if($erreur !==''):?>
                <div class="bg-red-100 border border-red-300 text-red-700 text-sm font-medium rounded-lg px-4 py-3 mb-5">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>
        
        <form method="GET" action="" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="search"
                value=""
                placeholder="Rechercher par titre ou auteur..."
                class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-2 rounded-lg transition"
            >
                Rechercher
            </button>
            <a
                href="catalogue.php"
                class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-semibold px-5 py-2 rounded-lg transition text-center"
            >
                Réinitialiser
            </a>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3.5">Titre</th>
                        <th class="px-5 py-3.5">Auteur</th>
                        <th class="px-5 py-3.5">ISBN</th>
                        <th class="px-5 py-3.5">Année</th>
                        <th class="px-5 py-3.5">Exemplaires</th>
                        
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">

                    <?php if (empty($ouvrages)): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-red-600 font-semibold">
                                Aucun livre ne correspond à votre recherche.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ouvrages as $o): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5 font-semibold text-slate-800"><?= htmlspecialchars($o["titre"])?></td>
                            <td class="px-5 py-3.5 text-slate-600"><?= htmlspecialchars($o["auteur"])?></td>
                            <td class="px-5 py-3.5 text-slate-500 font-mono text-xs"><?= htmlspecialchars($o["ISBN"])?></td>
                            <td class="px-5 py-3.5 text-slate-600"><?= htmlspecialchars($o["annee_publier"])?></td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <?= htmlspecialchars($o["NB_exemplaire"])?>
                                </span>
                            </td>
                            
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="modifier.php?id=<?= $o["ID_ouvrage"] ?>" class="text-blue-600 hover:underline font-medium">Modifier</a>
                                <a action="supprimer"   class="text-red-600 hover:underline font-medium">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>


                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
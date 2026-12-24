<?php

require_once "../functions/auth.php";
require_once "../functions/crud.php";
require_once "../config/db.php";

requireLogin();

$erreur ='';
$titre = '';
$auteur = '';
$ISBN = '';
$annee_publier = '';
$NB_exemplaire = '';


if($_SERVER["REQUEST_METHOD"] === "POST"){

    $titre = trim($_POST['titre'] ?? '');
    $auteur =trim($_POST['auteur'] ?? '');
    $ISBN =trim($_POST['ISBN'] ?? '');
    $annee_publier =trim($_POST['annee_publier'] ?? '');
    $annee =$annee_publier ==='' 
        ? null
        : filter_var($annee_publier, FILTER_VALIDATE_INT);


    $NB_exemplaire =filter_input(INPUT_POST,'NB_exemplaire', FILTER_VALIDATE_INT);
    

    if (
        
        $titre !=='' &&
        $auteur !=='' &&
        $ISBN !=='' &&
        $annee !==false && $annee !==null && 
        $NB_exemplaire  !==false && $NB_exemplaire !==null && $NB_exemplaire >=0){
        AjouterOuvrage($pdo, $titre, $auteur, $ISBN, $annee, $NB_exemplaire);

        $_SESSION['success'] = 'Ouvrage ajouté avec succès !';
        header('Location: catalogue.php');
        exit;   
    }else{
        $erreur = 'Veuillez remplir tous les champs obligatoires avec des valeurs valides.';
        
    }

}




?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un ouvrage - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

    <!-- Barre de navigation -->
    <nav class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="../index.php" class="text-xl font-bold text-blue-600">
                    Médiathèque
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="../index.php" class="hover:text-blue-600 transition">Dashboard</a>
                    <a href="catalogue.php" class="hover:text-blue-600 transition">Catalogue</a>
                    <a href="ouvrage_form.php" class="text-blue-600 font-semibold">Ajouter un ouvrage</a>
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

    <!-- Contenu principal -->
    <main class="max-w-2xl mx-auto px-4 sm:px-6 py-10">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Ajouter un ouvrage</h1>
            <p class="text-sm text-slate-500 mb-6">Remplissez les informations du livre et choisissez une ou plusieurs catégories.</p>

            <?php
                if($erreur !==''):?>
                <div class="bg-red-100 border border-red-300 text-red-700 text-sm font-medium rounded-lg px-4 py-3 mb-5">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="" class="space-y-5">

                <div>
                    <label for="titre" class="block text-sm font-medium text-slate-700 mb-1">Titre *</label>
                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        maxlength="100"
                        placeholder="Ex: Le Petit Prince"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="auteur" class="block text-sm font-medium text-slate-700 mb-1">Auteur *</label>
                    <input
                        type="text"
                        id="auteur"
                        name="auteur"
                        maxlength="50"
                        placeholder="Ex: Antoine de Saint-Exupéry"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-slate-700 mb-1">ISBN *</label>
                    <input
                        type="text"
                        id="isbn"
                        name="ISBN"
                        maxlength="50"
                        placeholder="Ex: 9782070612758"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="annee_publier" class="block text-sm font-medium text-slate-700 mb-1">Année de publication *</label>
                        <input
                            type="number"
                            id="annee_publier"
                            name="annee_publier"
                            min="1000"
                            max="2100"
                            placeholder="Ex: 1943"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="nb_exemplaire" class="block text-sm font-medium text-slate-700 mb-1">Nombre d'exemplaires *</label>
                        <input
                            type="number"
                            id="nb_exemplaire"
                            name="NB_exemplaire"
                            min="0"
                            placeholder="Ex: 5"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>
                </div>

                

                <div class="flex items-center gap-3 pt-2">
                    <button
                        
                        type="submit"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg transition"
                    >
                        Ajouter l'ouvrage
                    </button>
                    <a
                        href="catalogue.php"
                        class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold px-5 py-2.5 rounded-lg transition"
                    >
                        Annuler
                    </a>
                </div>

            </form>
        </div>

    </main>

</body>
</html>
<?php
require_once __DIR__ . '/functions/auth.php';

if (!isLoggedIn()) {
    header('Location: pages/login.php');
    exit;
}

$username = $_SESSION['user_nom'] ?? 'Utilisateur';
?>










<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

    <nav class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="index.php" class="text-xl font-bold text-blue-600">
                    Médiathèque
                </a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="index.php" class="text-blue-600 font-semibold">Dashboard</a>
                    <a href="pages/catalogue.php" class="hover:text-blue-600 transition">Catalogue</a>
                    <a href="pages/ouvrage_form.php" class="hover:text-blue-600 transition">Ajouter un ouvrage</a>
                    <a href="pages/prets.php" class="hover:text-blue-600 transition">Prêts &amp; Retours</a>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-600">
                    Bonjour, <strong class="text-slate-800"><?= htmlspecialchars($username) ?></strong>
                </span>
                <a
                    href="pages/logout.php"
                    class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition"
                >
                    Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-8">

        <section class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                Welcome <span class="text-blue-600"><?= htmlspecialchars($username) ?></span> to dashboard
            </h1>
            <p class="text-slate-500 mt-2">
                Gérez le catalogue des ouvrages, les catégories et les prêts des adhérents depuis cet espace.
            </p>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total Ouvrages</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">—</p>
                <p class="text-xs text-slate-400 mt-1">Table Ouvrages</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Adhérents Actifs</p>
                <p class="text-3xl font-bold text-emerald-600 mt-2">—</p>
                <p class="text-xs text-slate-400 mt-1">Table Adherents</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Prêts en cours</p>
                <p class="text-3xl font-bold text-amber-600 mt-2">—</p>
                <p class="text-xs text-slate-400 mt-1">date_retour_reelle NULL</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Catégories</p>
                <p class="text-3xl font-bold text-slate-700 mt-2">—</p>
                <p class="text-xs text-slate-400 mt-1">Table Categories</p>
            </div>
        </section>

        <section>
            <h2 class="text-lg font-bold text-slate-800 mb-4">Accès rapide</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <a href="pages/catalogue.php" class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-blue-400 hover:shadow transition">
                    <h3 class="text-base font-bold text-slate-800 group-hover:text-blue-600 transition">
                        Consulter le catalogue
                    </h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Voir tous les ouvrages, rechercher par titre ou auteur, modifier ou supprimer une fiche.
                    </p>
                    <span class="inline-block text-sm font-semibold text-blue-600 mt-4">Ouvrir →</span>
                </a>

                <a href="pages/ouvrage_form.php" class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-emerald-400 hover:shadow transition">
                    <h3 class="text-base font-bold text-slate-800 group-hover:text-emerald-600 transition">
                        Ajouter un ouvrage
                    </h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Enrichir le catalogue avec un nouveau livre et lui associer une ou plusieurs catégories.
                    </p>
                    <span class="inline-block text-sm font-semibold text-emerald-600 mt-4">Créer →</span>
                </a>

                <a href="pages/prets.php" class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-amber-400 hover:shadow transition">
                    <h3 class="text-base font-bold text-slate-800 group-hover:text-amber-600 transition">
                        Gérer les prêts et retours
                    </h3>
                    <p class="text-sm text-slate-500 mt-2">
                        Enregistrer un nouvel emprunt pour un adhérent et marquer les retours effectués.
                    </p>
                    <span class="inline-block text-sm font-semibold text-amber-600 mt-4">Gérer →</span>
                </a>

            </div>
        </section>

    </main>

    <footer class="max-w-6xl mx-auto px-4 sm:px-6 py-6 text-center text-xs text-slate-400">
        Médiathèque Connect &mdash; Application PHP / PDO / MySQL
    </footer>

</body>
</html>
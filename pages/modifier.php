<?php
require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../functions/crud.php';

requireLogin();

$id = filter_input(
    $_SERVER['REQUEST_METHOD'] === 'POST' ? INPUT_POST : INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if ($id === false || $id === null) {
    $_SESSION['error'] = 'ID d\'ouvrage invalide.';
    header('Location: catalogue.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Ouvrages WHERE ID_ouvrage = :id');
$stmt->execute(['id' => $id]);
$ouvrage = $stmt->fetch();

if (!$ouvrage) {
    $_SESSION['error'] = 'Ouvrage introuvable.';
    header('Location: catalogue.php');
    exit;
}

$erreur = '';
$titre = $ouvrage['titre'];
$auteur = $ouvrage['auteur'];
$ISBN = $ouvrage['ISBN'];
$annee_publier = (string) $ouvrage['annee_publier'];
$NB_exemplaire = (string) $ouvrage['NB_exemplaire'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $ISBN = trim($_POST['ISBN'] ?? '');
    $annee_publier = trim($_POST['annee_publier'] ?? '');
    $annee = ($annee_publier === '') ? false : filter_var($annee_publier, FILTER_VALIDATE_INT);
    $NB_exemplaire = filter_input(INPUT_POST, 'NB_exemplaire', FILTER_VALIDATE_INT);

    if (
        $titre !== '' &&
        $auteur !== '' &&
        $ISBN !== '' &&
        $annee !== false && $annee !== null &&
        $NB_exemplaire !== false && $NB_exemplaire !== null && $NB_exemplaire >= 0
    ) {
        try {
            ModifierOuvrage($pdo, $id, $titre, $auteur, $ISBN, $annee, $NB_exemplaire);
            $_SESSION['success'] = 'Ouvrage modifié avec succès !';
            header('Location: catalogue.php');
            exit;
        } catch (PDOException $e) {
            error_log('Erreur modification : ' . $e->getMessage() . "\n", 3, __DIR__ . '/../logs/errors.log');
            $erreur = 'Impossible de modifier cet ouvrage (vérifiez que l\'ISBN n\'existe pas déjà).';
        }
    } else {
        $erreur = 'Veuillez remplir tous les champs avec des valeurs valides.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un ouvrage - Médiathèque</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

    <nav class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="../index.php" class="text-xl font-bold text-blue-600">Médiathèque</a>
                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="../index.php" class="hover:text-blue-600 transition">Dashboard</a>
                    <a href="catalogue.php" class="text-blue-600 font-semibold">Catalogue</a>
                    <a href="ouvrage_form.php" class="hover:text-blue-600 transition">Ajouter un ouvrage</a>
                    <a href="prets.php" class="hover:text-blue-600 transition">Prêts &amp; Retours</a>
                </div>
            </div>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">Déconnexion</a>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 sm:px-6 py-10">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Modifier un ouvrage</h1>
            <p class="text-sm text-slate-500 mb-6">Corrigez les informations puis enregistrez.</p>

            <?php if ($erreur !== ''): ?>
                <div class="bg-red-100 border border-red-300 text-red-700 text-sm font-medium rounded-lg px-4 py-3 mb-5">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-5">
                <input type="hidden" name="id" value="<?= (int) $id ?>">

                <div>
                    <label for="titre" class="block text-sm font-medium text-slate-700 mb-1">Titre *</label>
                    <input type="text" id="titre" name="titre" maxlength="100" value="<?= htmlspecialchars($titre) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="auteur" class="block text-sm font-medium text-slate-700 mb-1">Auteur *</label>
                    <input type="text" id="auteur" name="auteur" maxlength="50" value="<?= htmlspecialchars($auteur) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-slate-700 mb-1">ISBN *</label>
                    <input type="text" id="isbn" name="ISBN" maxlength="50" value="<?= htmlspecialchars($ISBN) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="annee_publier" class="block text-sm font-medium text-slate-700 mb-1">Année de publication *</label>
                        <input type="number" id="annee_publier" name="annee_publier" min="1000" max="2100" value="<?= htmlspecialchars($annee_publier) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="nb_exemplaire" class="block text-sm font-medium text-slate-700 mb-1">Nombre d'exemplaires *</label>
                        <input type="number" id="nb_exemplaire" name="NB_exemplaire" min="0" value="<?= htmlspecialchars((string) $NB_exemplaire) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition">
                        Enregistrer les modifications
                    </button>
                    <a href="catalogue.php" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold px-5 py-2.5 rounded-lg transition">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
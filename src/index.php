<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/ajouter.php';
require_once __DIR__ . '/suprimer.php';
$formations = $pdo->query("SELECT * FROM formations
 left join formateurs on formateur_id=id_formateur
 left join categories on id_categorie=categorie_id;")->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillHub — Catalogue des formations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800">

    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4" aria-label="Navigation principale">
            <a href="index.php" class="text-2xl font-extrabold text-slate-900">Skill<span class="text-blue-600">Hub</span></a>
            <div class="flex items-center gap-5 text-sm font-semibold">
                <a href="index.php" class="text-slate-600 hover:text-blue-600">Formations</a>
                <a href="add.php" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Ajouter</a>
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">

        <section id="formations">
            <h1 class="text-3xl font-extrabold text-slate-900">Catalogue des formations</h1>

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($formations as $row):
                    echo '
                <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <img src="' . $row['image_url'] . '" alt="' . $row['intitule'] . '" class="h-44 w-full object-cover">
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs font-semibold">
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-700">' . $row['nom'] . '</span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">' . $row['statut'] . '</span>
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-slate-900">' . $row['intitule'] . '</h2>
                        <p class="mt-1 text-sm text-slate-500">' . $row['descript'] . '</p>
                        <ul class="mt-4 space-y-1 text-sm text-slate-600">
                            <li>Niveau : ' . $row['niveau'] . ' · ' . $row['duree_heures'] . ' h</li>
                            <li>Places : ' . $row['nombre_places'] . '</li>
                            <li>Contact : <a href="mailto:' . $row['email'] . '" class="text-blue-600 hover:underline">' . $row['email'] . '</a></li>
                        </ul>
                        <div class="mt-auto pt-4">
                            <p class="text-xl font-bold text-slate-900">' . $row['prix'] . ' DH</p>
                            <div class="mt-3 flex gap-2 border-t border-slate-100 pt-4">
                                <a href="edit.php?id=' . $row['id'] . '" class="flex-1 rounded-lg border border-slate-300 py-2 text-center text-sm font-semibold hover:bg-slate-50">Modifier</a>
                                <form method="post" class="flex-1" onsubmit="return confirm(\'Supprimer cette formation ?\');">
                                    <input type="hidden" name="id" value="' . $row['id'] . '">
                                    <button type="submit" name="supprimer" class="w-full rounded-lg bg-red-600 py-2 text-sm font-semibold text-white hover:bg-red-700">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>';
                endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white py-5 text-center text-sm text-slate-500">
        © 2026 SkillHub
    </footer>

</body>

</html>
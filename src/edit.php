<?php
require_once __DIR__ . '/db.php';
$id = $_GET['id'] ?? '';
$stmt = $pdo->prepare("SELECT formations.*, formateur_nom, email FROM formations LEFT JOIN formateurs ON formateur_id = id_formateur WHERE formations.id = ?");
$stmt->execute([$id]);
$f = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une formation — SkillHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <main class="mx-auto max-w-3xl px-4 py-10">
        <a href="index.php" class="text-sm font-semibold text-blue-600 hover:underline">← Retour au catalogue</a>
        <?php if ($f) { ?>
            <h1 class="mt-3 text-3xl font-extrabold text-slate-900">Modifier une formation</h1>
            <form method="post" action="modifier.php" class="mt-6 space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <input type="hidden" name="id" value="<?= $f['id'] ?>">
                <fieldset>
                    <legend class="mb-3 text-lg font-bold text-slate-900">Formateur</legend>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nom" class="mb-1 block text-sm font-semibold">Nom complet</label>
                            <input id="nom" name="nom" type="text" maxlength="50" required value="<?= $f['formateur_nom'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="email" class="mb-1 block text-sm font-semibold">E-mail</label>
                            <input id="email" name="email" type="email" maxlength="150" required value="<?= $f['email'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend class="mb-3 text-lg font-bold text-slate-900">Formation</legend>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="intitule" class="mb-1 block text-sm font-semibold">Intitulé</label>
                            <input id="intitule" name="intitule" type="text" maxlength="150" required value="<?= $f['intitule'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="descript" class="mb-1 block text-sm font-semibold">Description</label>
                            <textarea id="descript" name="descript" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"><?= $f['descript'] ?></textarea>
                        </div>
                        <div>
                            <label for="categorie_id" class="mb-1 block text-sm font-semibold">Catégorie</label>
                            <select id="categorie_id" name="categorie_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                <option value="1" <?= $f['categorie_id'] == 1 ? 'selected' : '' ?>>Développement Web</option>
                                <option value="2" <?= $f['categorie_id'] == 2 ? 'selected' : '' ?>>Design</option>
                                <option value="3" <?= $f['categorie_id'] == 3 ? 'selected' : '' ?>>Marketing Digital</option>
                                <option value="4" <?= $f['categorie_id'] == 4 ? 'selected' : '' ?>>Data</option>
                                <option value="5" <?= $f['categorie_id'] == 5 ? 'selected' : '' ?>>Management</option>
                            </select>
                        </div>
                        <div>
                            <label for="niveau" class="mb-1 block text-sm font-semibold">Niveau</label>
                            <select id="niveau" name="niveau" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                <option <?= $f['niveau'] == 'Débutant' ? 'selected' : '' ?>>Débutant</option>
                                <option <?= $f['niveau'] == 'Intermédiaire' ? 'selected' : '' ?>>Intermédiaire</option>
                                <option <?= $f['niveau'] == 'Avancé' ? 'selected' : '' ?>>Avancé</option>
                            </select>
                        </div>
                        <div>
                            <label for="duree_heures" class="mb-1 block text-sm font-semibold">Durée (heures)</label>
                            <input id="duree_heures" name="duree_heures" type="number" min="1" step="1" required value="<?= $f['duree_heures'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="prix" class="mb-1 block text-sm font-semibold">Prix (DH)</label>
                            <input id="prix" name="prix" type="number" min="0" step="0.01" required value="<?= $f['prix'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="date_debut" class="mb-1 block text-sm font-semibold">Date de début</label>
                            <input id="date_debut" name="date_debut" type="date" required value="<?= $f['date_debut'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="nombre_places" class="mb-1 block text-sm font-semibold">Nombre de places</label>
                            <input id="nombre_places" name="nombre_places" type="number" min="1" step="1" required value="<?= $f['nombre_places'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="image_url" class="mb-1 block text-sm font-semibold">Image (URL)</label>
                            <input id="image_url" name="image_url" type="url" maxlength="255" required value="<?= $f['image_url'] ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="statut" class="mb-1 block text-sm font-semibold">Statut</label>
                            <select id="statut" name="statut" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                <option <?= $f['statut'] == 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                                <option <?= $f['statut'] == 'Complet' ? 'selected' : '' ?>>Complet</option>
                                <option <?= $f['statut'] == 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <button type="submit" name="modifier" class="w-full rounded-lg bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-700 sm:w-auto sm:px-8">Enregistrer les modifications</button>
            </form>
        <?php } ?>
    </main>
</body>
</html>
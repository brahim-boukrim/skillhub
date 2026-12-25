<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une formation — SkillHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">
    <main class="mx-auto max-w-3xl px-4 py-10">
        <a href="index.php" class="text-sm font-semibold text-blue-600 hover:underline">← Retour au catalogue</a>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900">Ajouter une formation</h1>

        <form method="post" action="ajouter.php" class="mt-6 space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <fieldset>
                <legend class="mb-3 text-lg font-bold text-slate-900">Formateur</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nom" class="mb-1 block text-sm font-semibold">Nom complet</label>
                        <input id="nom" name="nom" type="text" maxlength="50" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-semibold">E-mail</label>
                        <input id="email" name="email" type="email" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend class="mb-3 text-lg font-bold text-slate-900">Formation</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="intitule" class="mb-1 block text-sm font-semibold">Intitulé</label>
                        <input id="intitule" name="intitule" type="text" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="descript" class="mb-1 block text-sm font-semibold">Description</label>
                        <textarea id="descript" name="descript" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>
                    </div>
                    <div>
                        <label for="categorie_id" class="mb-1 block text-sm font-semibold">Catégorie</label>
                        <select id="categorie_id" name="categorie_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="">Choisir une catégorie</option>
                            <option value="1">Développement Web</option>
                            <option value="2">Design</option>
                            <option value="3">Marketing Digital</option>
                            <option value="4">Data</option>
                            <option value="5">Management</option>
                        </select>
                    </div>
                    <div>
                        <label for="niveau" class="mb-1 block text-sm font-semibold">Niveau</label>
                        <select id="niveau" name="niveau" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="">Choisir un niveau</option>
                            <option>Débutant</option>
                            <option>Intermédiaire</option>
                            <option>Avancé</option>
                        </select>
                    </div>
                    <div>
                        <label for="duree_heures" class="mb-1 block text-sm font-semibold">Durée (heures)</label>
                        <input id="duree_heures" name="duree_heures" type="number" min="1" step="1" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="prix" class="mb-1 block text-sm font-semibold">Prix (DH)</label>
                        <input id="prix" name="prix" type="number" min="0" step="0.01" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="date_debut" class="mb-1 block text-sm font-semibold">Date de début</label>
                        <input id="date_debut" name="date_debut" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="nombre_places" class="mb-1 block text-sm font-semibold">Nombre de places</label>
                        <input id="nombre_places" name="nombre_places" type="number" min="1" step="1" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="image_url" class="mb-1 block text-sm font-semibold">Image (URL)</label>
                        <input id="image_url" name="image_url" type="url" maxlength="255" required placeholder="https://" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="statut" class="mb-1 block text-sm font-semibold">Statut</label>
                        <select id="statut" name="statut" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option>Disponible</option>
                            <option>Complet</option>
                            <option>Annulé</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            <button type="submit" name="ajouter" class="w-full rounded-lg bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-700 sm:w-auto sm:px-8">Enregistrer</button>
        </form>
    </main>
</body>

</html>
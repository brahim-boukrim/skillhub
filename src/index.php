<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez les formations SkillHub et développez vos compétences professionnelles.">
    <title>SkillHub — Apprenez. Progressez. Réussissez.</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navigation -->
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8" aria-label="Navigation principale">
            <a href="#accueil" class="flex items-center gap-3" aria-label="SkillHub, accueil">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-lg font-extrabold text-white">S</span>
                <span class="text-2xl font-extrabold tracking-tight text-slate-900">Skill<span class="text-blue-600">Hub</span></span>
            </a>

            <div class="hidden items-center gap-8 md:flex">
                <a href="#accueil" class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">Accueil</a>
                <a href="#formations" class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">Formations</a>
                <a href="#avantages" class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">Pourquoi SkillHub ?</a>
            </div>

            <a href="#formations" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                Explorer les formations
            </a>
        </nav>
    </header>

    <main>
        <!-- Hero -->
        <section id="accueil" class="relative isolate overflow-hidden bg-slate-950">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_80%_20%,rgba(59,130,246,0.32),transparent_35%),radial-gradient(circle_at_10%_90%,rgba(14,165,233,0.18),transparent_30%)]"></div>
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 md:grid-cols-2 md:py-28 lg:px-8">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-400/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-blue-200">
                        <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                        Construisez votre avenir
                    </span>
                    <h1 class="mt-7 max-w-2xl text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Apprenez aujourd'hui.<br>
                        <span class="text-blue-400">Réussissez demain.</span>
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-300 sm:text-lg">
                        Développez vos compétences avec des formations pratiques, des formateurs passionnés et un apprentissage pensé pour vos objectifs.
                    </p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#formations" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 font-bold text-white shadow-xl shadow-blue-900/30 transition hover:-translate-y-0.5 hover:bg-blue-500">
                            Découvrir le catalogue <span aria-hidden="true">→</span>
                        </a>
                        <a href="#avantages" class="inline-flex items-center justify-center rounded-xl border border-slate-600 px-6 py-3.5 font-bold text-white transition hover:border-slate-400 hover:bg-white/5">
                            En savoir plus
                        </a>
                    </div>
                    <div class="mt-12 flex flex-wrap gap-x-8 gap-y-4 border-t border-white/10 pt-7">
                        <div><p class="text-2xl font-extrabold text-white">+20</p><p class="mt-1 text-xs font-medium text-slate-400">Formations disponibles</p></div>
                        <div><p class="text-2xl font-extrabold text-white">100%</p><p class="mt-1 text-xs font-medium text-slate-400">Orienté pratique</p></div>
                        <div><p class="text-2xl font-extrabold text-white">5</p><p class="mt-1 text-xs font-medium text-slate-400">Domaines d'expertise</p></div>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl">
                    <div class="absolute -inset-4 rounded-[2rem] bg-blue-500/20 blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900 p-3 shadow-2xl">
                        <img
                            src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85"
                            alt="Équipe en formation et en collaboration"
                            class="h-72 w-full rounded-2xl object-cover sm:h-96"
                        >
                        <div class="absolute bottom-7 left-7 right-7 rounded-2xl border border-white/30 bg-white/95 p-4 shadow-xl backdrop-blur sm:p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Votre prochain chapitre</p>
                                    <p class="mt-1 text-lg font-extrabold text-slate-900">Commence ici.</p>
                                </div>
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-2xl text-blue-700" aria-hidden="true">✦</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Catalogue -->
        <section id="formations" class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-blue-600">Le catalogue</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Trouvez votre prochaine formation</h2>
                    <p class="mt-3 max-w-2xl leading-7 text-slate-500">Explorez des programmes conçus pour vous aider à apprendre de nouvelles compétences et à passer au niveau supérieur.</p>
                </div>
            </div>

            <!-- Catégories proposées -->
            <div class="mt-8 flex flex-wrap gap-2">
                <span class="rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">Développement Web</span>
                <span class="rounded-full bg-violet-100 px-4 py-2 text-sm font-semibold text-violet-700">Design</span>
                <span class="rounded-full bg-orange-100 px-4 py-2 text-sm font-semibold text-orange-700">Marketing Digital</span>
                <span class="rounded-full bg-cyan-100 px-4 py-2 text-sm font-semibold text-cyan-700">Data</span>
                <span class="rounded-full bg-rose-100 px-4 py-2 text-sm font-semibold text-rose-700">Management</span>
            </div>

            <!-- Formation cards: static demonstration content -->
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80" alt="Écran avec du code de développement web" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-blue-700">Développement Web</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-500"><span>Débutant</span><span>24 heures</span></div>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">Les bases du développement web</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-500">Apprenez à créer vos premières pages web avec HTML, CSS et JavaScript.</p>
                        <p class="mt-4 text-xs font-semibold text-slate-500">Formateur : <span class="text-slate-800">Amina El Mansouri</span></p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div><p class="text-xl font-extrabold text-slate-900">650 DH</p><p class="mt-0.5 text-xs text-slate-400">12 places disponibles</p></div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">Disponible</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=900&q=80" alt="Travail de conception graphique et design" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-violet-700">Design</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-500"><span>Intermédiaire</span><span>18 heures</span></div>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">UI/UX Design avec Figma</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-500">Concevez des interfaces intuitives et transformez vos idées en prototypes.</p>
                        <p class="mt-4 text-xs font-semibold text-slate-500">Formateur : <span class="text-slate-800">Yassine Benali</span></p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div><p class="text-xl font-extrabold text-slate-900">800 DH</p><p class="mt-0.5 text-xs text-slate-400">8 places disponibles</p></div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">Disponible</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=80" alt="Tableau de bord d'analyse marketing" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-orange-700">Marketing Digital</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-500"><span>Débutant</span><span>12 heures</span></div>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">Stratégie des réseaux sociaux</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-500">Construisez une présence digitale efficace et créez du contenu engageant.</p>
                        <p class="mt-4 text-xs font-semibold text-slate-500">Formateur : <span class="text-slate-800">Salma Idrissi</span></p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div><p class="text-xl font-extrabold text-slate-900">450 DH</p><p class="mt-0.5 text-xs text-slate-400">20 places disponibles</p></div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">Disponible</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=900&q=80" alt="Visualisation de données et graphiques" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-cyan-700">Data</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-500"><span>Intermédiaire</span><span>20 heures</span></div>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">Analyse de données avec Excel</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-500">Analysez vos données, créez des tableaux de bord et prenez de meilleures décisions.</p>
                        <p class="mt-4 text-xs font-semibold text-slate-500">Formateur : <span class="text-slate-800">Karim Tahiri</span></p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div><p class="text-xl font-extrabold text-slate-900">700 DH</p><p class="mt-0.5 text-xs text-slate-400">10 places disponibles</p></div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">Disponible</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=900&q=80" alt="Équipe participant à une réunion de projet" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-rose-700">Management</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-500"><span>Avancé</span><span>16 heures</span></div>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">Gestion de projet Agile</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-500">Maîtrisez les bases de Scrum, organisez votre équipe et suivez vos projets.</p>
                        <p class="mt-4 text-xs font-semibold text-slate-500">Formateur : <span class="text-slate-800">Nadia Amrani</span></p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div><p class="text-xl font-extrabold text-slate-900">900 DH</p><p class="mt-0.5 text-xs text-slate-400">0 place disponible</p></div>
                            <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">Complet</span>
                        </div>
                    </div>
                </article>

                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80" alt="Ordinateur portable utilisé pour apprendre à programmer" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-blue-700">Développement Web</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-500"><span>Avancé</span><span>30 heures</span></div>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">JavaScript : aller plus loin</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-500">Approfondissez JavaScript avec des exercices et des projets concrets.</p>
                        <p class="mt-4 text-xs font-semibold text-slate-500">Formateur : <span class="text-slate-800">Mehdi Alaoui</span></p>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <div><p class="text-xl font-extrabold text-slate-900">1 100 DH</p><p class="mt-0.5 text-xs text-slate-400">6 places disponibles</p></div>
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">Disponible</span>
                        </div>
                    </div>
                </article>
            </div>

        </section>

        <!-- Benefits -->
        <section id="avantages" class="border-y border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-5 py-20 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-extrabold uppercase tracking-[0.18em] text-blue-600">Pourquoi SkillHub ?</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Une formation qui vous fait avancer</h2>
                    <p class="mt-4 leading-7 text-slate-500">Tout ce qu'il faut pour apprendre efficacement et mettre vos nouvelles compétences en pratique.</p>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-7">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-700" aria-hidden="true">✦</span>
                        <h3 class="mt-5 text-lg font-extrabold text-slate-900">Formateurs qualifiés</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-500">Apprenez auprès de professionnels qui partagent leur expérience du terrain.</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-7">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700" aria-hidden="true">✓</span>
                        <h3 class="mt-5 text-lg font-extrabold text-slate-900">Apprentissage pratique</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-500">Progressez grâce à des exercices, des exemples et des projets concrets.</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-7">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100 text-xl text-violet-700" aria-hidden="true">◎</span>
                        <h3 class="mt-5 text-lg font-extrabold text-slate-900">Plusieurs domaines</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-500">Choisissez parmi le développement web, le design, la data et bien plus.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-blue-950">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-7 px-5 py-14 md:flex-row md:items-center lg:px-8">
                <div>
                    <h2 class="text-2xl font-extrabold text-white sm:text-3xl">Prêt à développer vos compétences ?</h2>
                    <p class="mt-2 text-sm leading-6 text-blue-100">Explorez le catalogue et trouvez la formation qui vous correspond.</p>
                </div>
                <a href="#formations" class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-white px-6 py-3.5 font-bold text-blue-950 transition hover:bg-blue-50">Voir les formations <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <a href="#accueil" class="text-xl font-extrabold text-white">Skill<span class="text-blue-400">Hub</span></a>
            <p class="text-sm">© 2026 SkillHub. Tous droits réservés.</p>
            <a href="#accueil" class="text-sm font-semibold transition hover:text-white">Retour en haut ↑</a>
        </div>
    </footer>

</body>
</html>

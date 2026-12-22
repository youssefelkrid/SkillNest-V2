
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest | Apprenez sans limites</title>
      <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-white text-slate-800">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white">
        <div class="mx-auto flex min-h-20 max-w-7xl items-center justify-between px-6">

            <a href="index.php" class="text-2xl font-extrabold text-slate-900">
                Skill<span class="text-indigo-600">Nest.</span>
            </a>

            <nav class="hidden items-center gap-8 md:flex">
                <a href="index.php" class="font-semibold text-indigo-600">Accueil</a>
                <a href="#courses" class="text-slate-600 hover:text-indigo-600">Cours</a>
                <a href="#categories" class="text-slate-600 hover:text-indigo-600">Catégories</a>
                <a href="#about" class="text-slate-600 hover:text-indigo-600">À propos</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="auth.php" class="px-4 py-2 font-semibold text-indigo-600">Connexion</a>
                <a href="auth.php" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700">
                    S'inscrire
                </a>
            </div>

        </div>
    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="bg-gradient-to-br from-indigo-50 to-blue-50 py-24">
            <div class="mx-auto flex max-w-7xl flex-col items-center gap-16 px-6 lg:flex-row">

                <div class="flex-1">

                    <span class="mb-6 inline-block rounded-full bg-indigo-100 px-4 py-2 text-sm font-semibold text-indigo-600">
                        🚀 Votre avenir commence ici
                    </span>

                    <h1 class="mb-6 text-4xl font-extrabold leading-tight text-slate-900 md:text-6xl">
                        Développez vos compétences
                        <span class="text-indigo-600">sans limites.</span>
                    </h1>

                    <p class="mb-8 max-w-xl text-lg leading-relaxed text-slate-600">
                        Découvrez des formations de qualité,
                        apprenez à votre rythme et développez
                        les compétences nécessaires pour réussir.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="#courses" class="rounded-lg bg-indigo-600 px-6 py-4 font-bold text-white hover:bg-indigo-700">
                            Explorer les cours →
                        </a>

                        <a href="#about" class="rounded-lg border border-slate-200 bg-white px-6 py-4 font-bold text-slate-800 hover:bg-slate-50">
                            En savoir plus
                        </a>
                    </div>

                    <div class="mt-12 flex flex-wrap gap-12">
                        <div>
                            <h3 class="text-3xl font-bold text-indigo-600">25+</h3>
                            <p class="text-sm text-slate-500">Formations</p>
                        </div>

                        <div>
                            <h3 class="text-3xl font-bold text-indigo-600">500+</h3>
                            <p class="text-sm text-slate-500">Apprenants</p>
                        </div>

                        <div>
                            <h3 class="text-3xl font-bold text-indigo-600">100%</h3>
                            <p class="text-sm text-slate-500">En ligne</p>
                        </div>
                    </div>

                </div>

                <div class="flex flex-1 justify-center">
                    <div class="w-full max-w-sm rounded-3xl bg-white p-10 shadow-2xl">

                        <div class="mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-indigo-100 text-5xl">
                            🎓
                        </div>

                        <h3 class="mb-2 text-2xl font-bold">Apprenez aujourd'hui</h3>
                        <p class="mb-10 text-slate-500">Construisez votre avenir demain.</p>

                        <div class="mb-3 flex justify-between text-sm">
                            <span>Votre progression</span>
                            <strong class="text-indigo-600">85%</strong>
                        </div>

                        <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full w-[85%] rounded-full bg-indigo-600"></div>
                        </div>

                    </div>
                </div>

            </div>
        </section>


        <!-- CATEGORIES -->
        <section class="py-24" id="categories">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">
                    <div>
                        <span class="font-bold tracking-widest text-indigo-600">NOS DOMAINES</span>
                        <h2 class="mt-2 text-3xl font-extrabold md:text-4xl">
                            Explorez nos catégories
                        </h2>
                    </div>

                    <p class="max-w-md text-slate-500">
                        Choisissez votre domaine et commencez votre parcours d'apprentissage.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                    <div class="rounded-2xl border border-slate-100 p-7 transition hover:-translate-y-2 hover:border-indigo-300 hover:shadow-xl">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-indigo-100 text-3xl">💻</div>
                        <h3 class="mb-2 text-lg font-bold">Développement</h3>
                        <p class="text-sm text-slate-500">8 formations disponibles</p>
                    </div>

                    <div class="rounded-2xl border border-slate-100 p-7 transition hover:-translate-y-2 hover:border-indigo-300 hover:shadow-xl">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-pink-100 text-3xl">🎨</div>
                        <h3 class="mb-2 text-lg font-bold">Design</h3>
                        <p class="text-sm text-slate-500">5 formations disponibles</p>
                    </div>

                    <div class="rounded-2xl border border-slate-100 p-7 transition hover:-translate-y-2 hover:border-indigo-300 hover:shadow-xl">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-orange-100 text-3xl">📈</div>
                        <h3 class="mb-2 text-lg font-bold">Marketing</h3>
                        <p class="text-sm text-slate-500">4 formations disponibles</p>
                    </div>

                    <div class="rounded-2xl border border-slate-100 p-7 transition hover:-translate-y-2 hover:border-indigo-300 hover:shadow-xl">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-green-100 text-3xl">🔐</div>
                        <h3 class="mb-2 text-lg font-bold">Cybersécurité</h3>
                        <p class="text-sm text-slate-500">3 formations disponibles</p>
                    </div>

                </div>
            </div>
        </section>


        <!-- COURSES -->
        <section class="bg-slate-50 py-24" id="courses">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">
                    <div>
                        <span class="font-bold tracking-widest text-indigo-600">APPRENEZ AVEC NOUS</span>
                        <h2 class="mt-2 text-3xl font-extrabold md:text-4xl">
                            Nos formations populaires
                        </h2>
                    </div>

                    <a href="auth.php" class="font-bold text-indigo-600 hover:text-indigo-800">
                        Voir tous les cours →
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">

                    <!-- HTML -->
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex h-44 items-center justify-between bg-gradient-to-br from-orange-500 to-orange-300 px-7 text-white">
                            <span class="text-2xl font-extrabold">HTML5</span>
                            <span class="text-6xl">🌐</span>
                        </div>

                        <div class="p-6">
                            <div class="mb-4 flex justify-between gap-2 text-xs font-bold">
                                <span class="rounded-md bg-indigo-50 px-3 py-2 text-indigo-600">Développement</span>
                                <span class="rounded-md bg-green-50 px-3 py-2 text-green-600">Débutant</span>
                            </div>

                            <h3 class="mb-3 text-xl font-bold">Apprendre HTML5 de A à Z</h3>

                            <p class="mb-5 text-sm leading-relaxed text-slate-500">
                                Découvrez les bases du développement web et créez vos premières pages.
                            </p>

                            <div class="flex justify-between border-b border-slate-100 pb-5 text-xs text-slate-500">
                                <span>📚 12 leçons</span>
                                <span>⏱ 8 heures</span>
                            </div>

                            <div class="flex items-center justify-between pt-5">
                                <strong class="text-lg text-green-600">Gratuit</strong>
                                <a href="auth.php" class="font-bold text-indigo-600">Découvrir →</a>
                            </div>
                        </div>
                    </article>


                    <!-- JAVASCRIPT -->
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex h-44 items-center justify-between bg-gradient-to-br from-yellow-500 to-yellow-300 px-7 text-white">
                            <span class="text-2xl font-extrabold">JavaScript</span>
                            <span class="text-6xl">⚡</span>
                        </div>

                        <div class="p-6">
                            <div class="mb-4 flex justify-between gap-2 text-xs font-bold">
                                <span class="rounded-md bg-indigo-50 px-3 py-2 text-indigo-600">Développement</span>
                                <span class="rounded-md bg-orange-50 px-3 py-2 text-orange-600">Intermédiaire</span>
                            </div>

                            <h3 class="mb-3 text-xl font-bold">Maîtriser JavaScript</h3>

                            <p class="mb-5 text-sm leading-relaxed text-slate-500">
                                Apprenez à rendre vos sites web interactifs avec JavaScript.
                            </p>

                            <div class="flex justify-between border-b border-slate-100 pb-5 text-xs text-slate-500">
                                <span>📚 18 leçons</span>
                                <span>⏱ 15 heures</span>
                            </div>

                            <div class="flex items-center justify-between pt-5">
                                <strong class="text-lg text-green-600">Gratuit</strong>
                                <a href="auth.php" class="font-bold text-indigo-600">Découvrir →</a>
                            </div>
                        </div>
                    </article>


                    <!-- PHP -->
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex h-44 items-center justify-between bg-gradient-to-br from-indigo-600 to-indigo-400 px-7 text-white">
                            <span class="text-2xl font-extrabold">PHP</span>
                            <span class="text-6xl">🐘</span>
                        </div>

                        <div class="p-6">
                            <div class="mb-4 flex justify-between gap-2 text-xs font-bold">
                                <span class="rounded-md bg-indigo-50 px-3 py-2 text-indigo-600">Développement</span>
                                <span class="rounded-md bg-orange-50 px-3 py-2 text-orange-600">Intermédiaire</span>
                            </div>

                            <h3 class="mb-3 text-xl font-bold">Développement Web avec PHP</h3>

                            <p class="mb-5 text-sm leading-relaxed text-slate-500">
                                Découvrez le développement backend et créez des applications dynamiques.
                            </p>

                            <div class="flex justify-between border-b border-slate-100 pb-5 text-xs text-slate-500">
                                <span>📚 20 leçons</span>
                                <span>⏱ 18 heures</span>
                            </div>

                            <div class="flex items-center justify-between pt-5">
                                <strong class="text-lg text-green-600">Gratuit</strong>
                                <a href="auth.php" class="font-bold text-indigo-600">Découvrir →</a>
                            </div>
                        </div>
                    </article>


                    <!-- PYTHON -->
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex h-44 items-center justify-between bg-gradient-to-br from-sky-600 to-yellow-400 px-7 text-white">
                            <span class="text-2xl font-extrabold">Python</span>
                            <span class="text-6xl">🐍</span>
                        </div>

                        <div class="p-6">
                            <div class="mb-4 flex justify-between gap-2 text-xs font-bold">
                                <span class="rounded-md bg-indigo-50 px-3 py-2 text-indigo-600">Programmation</span>
                                <span class="rounded-md bg-green-50 px-3 py-2 text-green-600">Débutant</span>
                            </div>

                            <h3 class="mb-3 text-xl font-bold">Python pour débutants</h3>

                            <p class="mb-5 text-sm leading-relaxed text-slate-500">
                                Apprenez la programmation avec le langage Python.
                            </p>

                            <div class="flex justify-between border-b border-slate-100 pb-5 text-xs text-slate-500">
                                <span>📚 15 leçons</span>
                                <span>⏱ 10 heures</span>
                            </div>

                            <div class="flex items-center justify-between pt-5">
                                <strong class="text-lg text-green-600">Gratuit</strong>
                                <a href="auth.php" class="font-bold text-indigo-600">Découvrir →</a>
                            </div>
                        </div>
                    </article>


                    <!-- UI DESIGN -->
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex h-44 items-center justify-between bg-gradient-to-br from-pink-600 to-purple-400 px-7 text-white">
                            <span class="text-2xl font-extrabold">UI Design</span>
                            <span class="text-6xl">🎨</span>
                        </div>

                        <div class="p-6">
                            <div class="mb-4 flex justify-between gap-2 text-xs font-bold">
                                <span class="rounded-md bg-pink-50 px-3 py-2 text-pink-600">Design</span>
                                <span class="rounded-md bg-green-50 px-3 py-2 text-green-600">Débutant</span>
                            </div>

                            <h3 class="mb-3 text-xl font-bold">Les bases du UI Design</h3>

                            <p class="mb-5 text-sm leading-relaxed text-slate-500">
                                Apprenez à concevoir des interfaces modernes et attractives.
                            </p>

                            <div class="flex justify-between border-b border-slate-100 pb-5 text-xs text-slate-500">
                                <span>📚 10 leçons</span>
                                <span>⏱ 7 heures</span>
                            </div>

                            <div class="flex items-center justify-between pt-5">
                                <strong class="text-lg text-green-600">Gratuit</strong>
                                <a href="auth.php" class="font-bold text-indigo-600">Découvrir →</a>
                            </div>
                        </div>
                    </article>


                    <!-- MYSQL -->
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">
                        <div class="flex h-44 items-center justify-between bg-gradient-to-br from-cyan-700 to-teal-400 px-7 text-white">
                            <span class="text-2xl font-extrabold">MySQL</span>
                            <span class="text-6xl">🗄️</span>
                        </div>

                        <div class="p-6">
                            <div class="mb-4 flex justify-between gap-2 text-xs font-bold">
                                <span class="rounded-md bg-cyan-50 px-3 py-2 text-cyan-700">Base de données</span>
                                <span class="rounded-md bg-orange-50 px-3 py-2 text-orange-600">Intermédiaire</span>
                            </div>

                            <h3 class="mb-3 text-xl font-bold">Maîtriser les bases de données</h3>

                            <p class="mb-5 text-sm leading-relaxed text-slate-500">
                                Apprenez SQL et gérez vos données efficacement avec MySQL.
                            </p>

                            <div class="flex justify-between border-b border-slate-100 pb-5 text-xs text-slate-500">
                                <span>📚 14 leçons</span>
                                <span>⏱ 12 heures</span>
                            </div>

                            <div class="flex items-center justify-between pt-5">
                                <strong class="text-lg text-green-600">Gratuit</strong>
                                <a href="auth.php" class="font-bold text-indigo-600">Découvrir →</a>
                            </div>
                        </div>
                    </article>

                </div>
            </div>
        </section>


        <!-- ABOUT -->
        <section class="py-24" id="about">
            <div class="mx-auto flex max-w-7xl flex-col gap-12 px-6 md:flex-row md:items-center">

                <div class="flex-1">
                    <span class="font-bold tracking-widest text-indigo-600">POURQUOI SKILLNEST ?</span>

                    <h2 class="mb-6 mt-3 text-3xl font-extrabold leading-tight md:text-4xl">
                        Apprenez à votre rythme,
                        construisez votre avenir.
                    </h2>

                    <p class="mb-7 max-w-xl leading-relaxed text-slate-500">
                        SkillNest vous accompagne dans votre apprentissage grâce à des formations accessibles et adaptées à tous les niveaux.
                    </p>

                    <a href="auth.php" class="inline-block rounded-lg bg-indigo-600 px-6 py-4 font-bold text-white hover:bg-indigo-700">
                        Commencer maintenant →
                    </a>
                </div>

                <div class="flex-1 space-y-5">
                    <div class="rounded-xl bg-indigo-50 p-5 font-semibold">✓ Formations accessibles en ligne</div>
                    <div class="rounded-xl bg-indigo-50 p-5 font-semibold">✓ Apprentissage à votre rythme</div>
                    <div class="rounded-xl bg-indigo-50 p-5 font-semibold">✓ Suivi de votre progression</div>
                    <div class="rounded-xl bg-indigo-50 p-5 font-semibold">✓ Contenu organisé par leçon</div>
                </div>

            </div>
        </section>

    </main>


    <!-- FOOTER -->
    <footer class="bg-slate-900 pt-14 text-white">

        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-10 px-6 pb-12 md:flex-row">

            <div>
                <a href="index.php" class="text-2xl font-extrabold">
                    Skill<span class="text-indigo-400">Nest.</span>
                </a>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-400">
                    Apprenez, développez vos compétences et construisez votre avenir.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-7 text-sm text-slate-300">
                <a href="index.php" class="hover:text-white">Accueil</a>
                <a href="#courses" class="hover:text-white">Cours</a>
                <a href="#categories" class="hover:text-white">Catégories</a>
                <a href="auth.php" class="hover:text-white">Connexion</a>
            </div>

        </div>

        <div class="border-t border-slate-700 py-6 text-center text-sm text-slate-400">
            © 2026 SkillNest. Tous droits réservés.
        </div>

    </footer>

</body>
</html>

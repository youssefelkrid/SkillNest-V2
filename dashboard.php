
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillNest | Dashboard</title>

    <link rel="stylesheet" href="assets/style.css">
    <script type="module" src="assets/script.js" defer></script>  
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-slate-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-white p-6 hidden md:block">

            <a href="index.php" class="text-2xl font-bold text-indigo-400">
                SkillNest
            </a>

            <p class="text-xs text-slate-400 mt-2 mb-10">
                LEARNING PLATFORM
            </p>

            <nav class="space-y-3">

                <a href="#" class="block bg-indigo-600 px-4 py-3 rounded-lg">
                    Dashboard
                </a>

                <a href="#courses" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Mes cours
                </a>

                <a href="#progress" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Ma progression
                </a>

                <a href="#lessons" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Mes leçons
                </a>

            </nav>

            <div class="mt-20 border-t border-slate-700 pt-6">

                <a href="auth.php" class="block text-red-400 hover:text-red-300">
                    Déconnexion
                </a>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 md:p-10">

            <!-- HEADER -->
            <header class="flex flex-wrap justify-between items-center gap-4 mb-10">

                <div>
                    <h1 class="text-3xl font-bold text-slate-800">
                        Dashboard
                    </h1>

                    <p class="text-slate-500 mt-1">
                        Bienvenue sur votre espace SkillNest.
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <select id="roleSelector"
                        class="border border-slate-300 bg-white rounded-lg px-4 py-3 outline-none">

                        <option value="apprenant">Apprenant</option>
                        <option value="admin">Admin</option>

                    </select>

                    <div class="bg-indigo-600 text-white w-11 h-11 rounded-full flex items-center justify-center font-bold">
                        Y
                    </div>

                </div>

            </header>

            <!-- APPRENANT DASHBOARD -->
            <section id="apprenantDashboard">

                <h2 class="text-xl font-bold text-slate-800 mb-5">
                    Vue générale
                </h2>

                <!-- STATISTICS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <p class="text-slate-500">Cours inscrits</p>
                        <h3 class="text-3xl font-bold text-indigo-600 mt-3">4</h3>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <p class="text-slate-500">Leçons terminées</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-3">12</h3>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <p class="text-slate-500">Progression moyenne</p>
                        <h3 class="text-3xl font-bold text-orange-500 mt-3">65%</h3>
                    </div>

                </div>

                <!-- COURSES -->
                <section id="courses" class="mb-10">

                    <h2 class="text-xl font-bold text-slate-800 mb-5">
                        Mes cours
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Course 1 -->
                        <div class="bg-white rounded-xl p-6 shadow-sm">

                            <div class="flex justify-between items-center mb-4">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                    Développement Web
                                </span>

                                <span class="text-slate-500 text-sm">75%</span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-800">
                                HTML5 & CSS3
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Apprenez les bases du développement web.
                            </p>

                            <div class="w-full bg-slate-200 h-2 rounded-full mt-5">
                                <div class="bg-indigo-600 h-2 rounded-full w-3/4"></div>
                            </div>

                            <button class="mt-5 text-indigo-600 font-semibold hover:text-indigo-800">
                                Continuer le cours →
                            </button>

                        </div>

                        <!-- Course 2 -->
                        <div class="bg-white rounded-xl p-6 shadow-sm">

                            <div class="flex justify-between items-center mb-4">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Programmation
                                </span>

                                <span class="text-slate-500 text-sm">40%</span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-800">
                                JavaScript
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Découvrez la programmation avec JavaScript.
                            </p>

                            <div class="w-full bg-slate-200 h-2 rounded-full mt-5">
                                <div class="bg-indigo-600 h-2 rounded-full w-2/5"></div>
                            </div>

                            <button class="mt-5 text-indigo-600 font-semibold hover:text-indigo-800">
                                Continuer le cours →
                            </button>

                        </div>

                    </div>

                </section>

                <!-- PROGRESS -->
                <section id="progress" class="bg-white rounded-xl p-6 shadow-sm mb-10">

                    <h2 class="text-xl font-bold text-slate-800 mb-4">
                        Ma progression
                    </h2>

                    <p class="text-slate-500 mb-4">
                        Vous êtes sur la bonne voie. Continuez à apprendre !
                    </p>

                    <div class="flex justify-between text-sm mb-2">
                        <span>Progression générale</span>
                        <span class="font-bold">65%</span>
                    </div>

                    <div class="w-full bg-slate-200 h-3 rounded-full">
                        <div class="bg-green-500 h-3 rounded-full w-[65%]"></div>
                    </div>

                </section>

                <!-- LESSONS -->
                <section id="lessons" class="bg-white rounded-xl p-6 shadow-sm">

                    <h2 class="text-xl font-bold text-slate-800 mb-5">
                        Dernières leçons
                    </h2>

                    <div class="space-y-4">

                        <div class="flex justify-between items-center border-b pb-4">
                            <div>
                                <h3 class="font-semibold">Introduction HTML</h3>
                                <p class="text-sm text-slate-500">HTML5</p>
                            </div>

                            <span class="text-green-600 text-sm font-semibold">
                                Terminée
                            </span>
                        </div>

                        <div class="flex justify-between items-center border-b pb-4">
                            <div>
                                <h3 class="font-semibold">Les variables JavaScript</h3>
                                <p class="text-sm text-slate-500">JavaScript</p>
                            </div>

                            <span class="text-orange-500 text-sm font-semibold">
                                En cours
                            </span>
                        </div>

                    </div>

                </section>

            </section>

            <!-- ADMIN DASHBOARD -->
            <section id="adminDashboard" class="hidden">

                <h2 class="text-xl font-bold text-slate-800 mb-5">
                    Administration
                </h2>

                <!-- ADMIN STATISTICS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <p class="text-slate-500">Total utilisateurs</p>
                        <h3 class="text-3xl font-bold text-indigo-600 mt-3">9</h3>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <p class="text-slate-500">Total cours</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-3">26</h3>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm">
                        <p class="text-slate-500">Inscriptions</p>
                        <h3 class="text-3xl font-bold text-orange-500 mt-3">24</h3>
                    </div>

                </div>

                <!-- COURSE MANAGEMENT -->
                <div class="bg-white rounded-xl p-6 shadow-sm">

                    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

                        <h2 class="text-xl font-bold text-slate-800">
                            Gestion des cours
                        </h2>

                        <button
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-semibold">
                            + Ajouter un cours
                        </button>

                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full text-left">

                            <thead>
                                <tr class="border-b text-slate-500 text-sm">
                                    <th class="py-4">ID</th>
                                    <th class="py-4">Titre</th>
                                    <th class="py-4">Formateur</th>
                                    <th class="py-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr class="border-b">
                                    <td class="py-4">1</td>
                                    <td class="py-4 font-semibold">HTML5</td>
                                    <td class="py-4">Ahmed</td>
                                    <td class="py-4">
                                        <button class="text-blue-600 mr-3">Modifier</button>
                                        <button class="text-red-600">Supprimer</button>
                                    </td>
                                </tr>

                                <tr class="border-b">
                                    <td class="py-4">3</td>
                                    <td class="py-4 font-semibold">JavaScript</td>
                                    <td class="py-4">Sara</td>
                                    <td class="py-4">
                                        <button class="text-blue-600 mr-3">Modifier</button>
                                        <button class="text-red-600">Supprimer</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="py-4">4</td>
                                    <td class="py-4 font-semibold">PHP</td>
                                    <td class="py-4">Youssef</td>
                                    <td class="py-4">
                                        <button class="text-blue-600 mr-3">Modifier</button>
                                        <button class="text-red-600">Supprimer</button>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

  

</body>
</html>

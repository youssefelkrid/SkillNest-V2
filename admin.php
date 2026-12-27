<?php

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"]);
    $formateur = trim($_POST["formateur"]);
    $niveau = $_POST["niveau"];
    $description = $_POST["description"];
    $duree_heures = $_POST["duree_heures"];
    $category_id = $_POST["category_id"];

    $requet = "INSERT INTO coursees
               (titre, formateur, niveau, description ,duree_heures, category_id)
               VALUES
               (:titre, :formateur, :niveau, :description , :duree_heures, :category_id)";

    $preparerequet = $pdo->prepare($requet);

    $preparerequet->execute([
        "titre" => $titre,
        "formateur" => $formateur,
        "niveau" => $niveau,
        "description" => $description,
        "duree_heures" => $duree_heures,
        "category_id" => $category_id
    ]);

    echo "Cours ajouté avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest | Administration</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
        <a href="admin.php" class="text-2xl font-bold text-indigo-600">
            SkillNest
        </a>

        <div class="flex items-center gap-4">
            <span class="text-slate-600 font-medium">Administrateur</span>
            <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">
                A
            </div>
            <a href="auth.php" class="text-red-500 font-medium hover:text-red-700">
                Déconnexion
            </a>
        </div>
    </nav>

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class="hidden md:block w-64 bg-slate-900 min-h-screen p-6 text-white">

            <p class="text-xs text-slate-400 mb-6">MENU ADMINISTRATION</p>

            <nav class="space-y-3">
                <a href="#dashboard" class="block bg-indigo-600 px-4 py-3 rounded-lg">
                    Dashboard
                </a>

                <a href="#courses" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Gestion des cours
                </a>

                <a href="#add-course" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Ajouter un cours
                </a>

                <a href="#lessons" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Gestion des leçons
                </a>
            </nav>

        </aside>

        <!-- MAIN -->
        <main class="flex-1 p-6 md:p-10">

            <!-- HEADER -->
            <section id="dashboard" class="mb-8">
                <h1 class="text-3xl font-bold text-slate-800">
                    Dashboard Admin
                </h1>

                <p class="text-slate-500 mt-2">
                    Gérez les cours et les contenus de votre plateforme.
                </p>
            </section>

            <!-- STATISTICS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Total utilisateurs</p>
                    <h2 class="text-3xl font-bold text-indigo-600 mt-3">9</h2>
                    <p class="text-sm text-slate-400 mt-2">Comptes enregistrés</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Total cours</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-3">26</h2>
                    <p class="text-sm text-slate-400 mt-2">Cours disponibles</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Inscriptions</p>
                    <h2 class="text-3xl font-bold text-orange-500 mt-3">24</h2>
                    <p class="text-sm text-slate-400 mt-2">Inscriptions aux cours</p>
                </div>

            </section>

            <!-- COURSES TABLE -->
            <section id="courses" class="bg-white rounded-xl shadow-sm p-6 mb-10">

                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">
                            Gestion des cours
                        </h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Consultez et gérez les cours de SkillNest.
                        </p>
                    </div>

                    <a href="#add-course"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-semibold">
                        + Ajouter un cours
                    </a>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left min-w-[650px]">

                        <thead>
                            <tr class="border-b text-slate-500 text-sm">
                                <th class="py-4 px-3">ID</th>
                                <th class="py-4 px-3">Titre</th>
                                <th class="py-4 px-3">Formateur</th>
                                <th class="py-4 px-3">Niveau</th>
                                <th class="py-4 px-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="text-slate-700">

                            <tr class="border-b">
                                <td class="py-4 px-3">1</td>
                                <td class="py-4 px-3 font-semibold">HTML5</td>
                                <td class="py-4 px-3">Ahmed</td>
                                <td class="py-4 px-3">Débutant</td>
                                <td class="py-4 px-3">
                                    <button type="button" class="text-blue-600 font-medium mr-3">
                                        Modifier
                                    </button>
                                    <button type="button" class="text-red-600 font-medium">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>

                            <tr class="border-b">
                                <td class="py-4 px-3">3</td>
                                <td class="py-4 px-3 font-semibold">JavaScript</td>
                                <td class="py-4 px-3">Sara</td>
                                <td class="py-4 px-3">Intermédiaire</td>
                                <td class="py-4 px-3">
                                    <button type="button" class="text-blue-600 font-medium mr-3">
                                        Modifier
                                    </button>
                                    <button type="button" class="text-red-600 font-medium">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>

                            <tr class="border-b">
                                <td class="py-4 px-3">4</td>
                                <td class="py-4 px-3 font-semibold">PHP</td>
                                <td class="py-4 px-3">Youssef</td>
                                <td class="py-4 px-3">Débutant</td>
                                <td class="py-4 px-3">
                                    <button type="button" class="text-blue-600 font-medium mr-3">
                                        Modifier
                                    </button>
                                    <button type="button" class="text-red-600 font-medium">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

            <!-- ADD COURSE FORM -->
            <section id="add-course" class="bg-white rounded-xl shadow-sm p-6 mb-10">

                <h2 class="text-xl font-bold text-slate-800 mb-2">
                    Ajouter un cours
                </h2>

                <p class="text-sm text-slate-500 mb-6">
                    Remplissez les informations du nouveau cours.
                </p>

                <form method="POST" class="space-y-5">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Titre du cours
                        </label>
                        <input type="text" name="titre" placeholder="Exemple : Laravel"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            description
                        </label>
                        <textarea name="description" rows="3" placeholder="Description du cours..."
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Formateur
                            </label>
                            <input type="text" name="formateur" placeholder="Nom du formateur"
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Niveau
                            </label>
                            <select name="niveau"
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500">
                                <option value="">Choisir un niveau</option>
                                <option value="debutant">Débutant</option>
                                <option value="intermediaire">Intermédiaire</option>
                                <option value="avance">Avancé</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                category
                            </label>
                            <select name="category_id"
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500">
                                <option value="">Choisir un niveau</option>
                                <option value="1">Programmation</option>
                                <option value="2">Web Development</option>
                                <option value="3">Design</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Durée
                            </label>
                            <input type="number" name="duree_heures" placeholder="Nom du formateur"
                                class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500">
                        </div>


                    </div>

                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold">
                        Ajouter le cours
                    </button>

                </form>

            </section>

            <!-- LESSONS -->
            <section id="lessons" class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="text-xl font-bold text-slate-800 mb-2">
                    Gestion des leçons
                </h2>

                <p class="text-slate-500">
                    Vous pourrez ajouter, modifier et supprimer les leçons de chaque cours depuis cette section.
                </p>

                <div class="mt-5 bg-slate-50 border border-slate-200 rounded-lg p-5">
                    <p class="font-semibold text-slate-700">Gestion des contenus pédagogiques</p>
                    <p class="text-sm text-slate-500 mt-1">
                        Les fonctionnalités seront connectées à la base de données dans la prochaine étape.
                    </p>
                </div>

            </section>

        </main>

    </div>

</body>

</html>
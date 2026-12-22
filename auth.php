
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest | Authentication</title>
    <link rel="stylesheet" href="assets/style.css">
    <script type="module" src="assets/script.js" defer></script>  
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-slate-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="index.php" class="text-2xl font-bold text-indigo-600">
                SkillNest
            </a>

            <a href="index.php"
               class="text-slate-600 hover:text-indigo-600 font-medium">
                Retour à l'accueil
            </a>

        </div>
    </nav>

    <!-- Authentication Section -->
    <main class="min-h-[85vh] flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

            <!-- Title -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-slate-800">
                    Bienvenue sur SkillNest
                </h1>

                <p class="text-slate-500 mt-2">
                    Apprenez, progressez et développez vos compétences.
                </p>
            </div>

            <!-- Switch Buttons -->
            <div class="flex bg-slate-100 rounded-lg p-1 mb-8">

                <button id="loginTab"
                    onclick="showLogin()"
                    class="w-1/2 py-3 rounded-lg bg-indigo-600 text-white font-semibold">
                    Connexion
                </button>

                <button id="registerTab"
                    onclick="showRegister()"
                    class="w-1/2 py-3 rounded-lg text-slate-600 font-semibold">
                    Inscription
                </button>

            </div>

            <!-- Login Form -->
            <form id="loginForm">

                <h2 class="text-xl font-bold text-slate-800 mb-6">
                    Se connecter
                </h2>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Adresse Email
                    </label>

                    <input type="email"
                        placeholder="exemple@gmail.com"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Mot de passe
                    </label>

                    <input type="password"
                        placeholder="Votre mot de passe"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition">
                    Se connecter
                </button>

            </form>

            <!-- Register Form -->
            <form id="registerForm" class="hidden">

                <h2 class="text-xl font-bold text-slate-800 mb-6">
                    Créer un compte
                </h2>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Nom complet
                    </label>

                    <input type="text"
                        placeholder="Votre nom complet"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Adresse Email
                    </label>

                    <input type="email"
                        placeholder="exemple@gmail.com"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Mot de passe
                    </label>

                    <input type="password"
                        placeholder="Créer un mot de passe"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Confirmer le mot de passe
                    </label>

                    <input type="password"
                        placeholder="Confirmer votre mot de passe"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition">
                    Créer mon compte
                </button>

            </form>

            <p class="text-center text-sm text-slate-500 mt-6">
                En continuant, vous acceptez nos conditions d'utilisation.
            </p>

        </div>

    </main>

   

</body>
</html>


        const loginForm = document.getElementById("loginForm");
        const registerForm = document.getElementById("registerForm");

        const loginTab = document.getElementById("loginTab");
        const registerTab = document.getElementById("registerTab");

        function showLogin() {

            loginForm.classList.remove("hidden");
            registerForm.classList.add("hidden");

            loginTab.classList.add("bg-indigo-600", "text-white");
            loginTab.classList.remove("text-slate-600");

            registerTab.classList.remove("bg-indigo-600", "text-white");
            registerTab.classList.add("text-slate-600");

        }

        function showRegister() {

            registerForm.classList.remove("hidden");
            loginForm.classList.add("hidden");

            registerTab.classList.add("bg-indigo-600", "text-white");
            registerTab.classList.remove("text-slate-600");

            loginTab.classList.remove("bg-indigo-600", "text-white");
            loginTab.classList.add("text-slate-600");

        }
         const roleSelector = document.getElementById("roleSelector");

        const apprenantDashboard = document.getElementById("apprenantDashboard");

        const adminDashboard = document.getElementById("adminDashboard");

        roleSelector.addEventListener("change", function () {

            if (roleSelector.value === "admin") {

                apprenantDashboard.classList.add("hidden");
                adminDashboard.classList.remove("hidden");

            } else {

                adminDashboard.classList.add("hidden");
                apprenantDashboard.classList.remove("hidden");

            }

        });
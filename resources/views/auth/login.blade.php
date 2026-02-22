<x-guest-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="mb-6">
        <h1 class="text-xl font-semibold">Iniciar sesión</h1>
        <p class="text-sm text-gray-600">Acceso solo para usuarios autorizados (Firebase Authentication).</p>
    </div>

    <div id="errBox" class="hidden mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700"></div>
    <div id="okBox" class="hidden mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700"></div>

    <form id="loginForm" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" required autofocus autocomplete="username" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" required autocomplete="current-password" />
        </div>

        <div class="flex items-center justify-between">
            <button id="btnLogin" type="submit"
                class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                Entrar
            </button>

            <button id="btnForgot" type="button" class="text-sm text-indigo-700 hover:underline">
                ¿Olvidaste tu contraseña?
            </button>
        </div>
    </form>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <script>
        const form = document.getElementById('loginForm');
        const errBox = document.getElementById('errBox');
        const okBox = document.getElementById('okBox');
        const btnForgot = document.getElementById('btnForgot');

        function setMsg(el, msg) {
            el.textContent = msg || '';
            el.classList.toggle('hidden', !msg);
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            setMsg(errBox, '');
            setMsg(okBox, '');

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            try {
                const data = await window.FirebaseLogin.login(email, password);
                setMsg(okBox, 'Login OK. Redirigiendo...');
                window.location.href = data.redirect || '/dashboard';
            } catch (err) {
                setMsg(errBox, err.message || 'Error de autenticación.');
            }
        });

        btnForgot.addEventListener('click', async () => {
            setMsg(errBox, '');
            setMsg(okBox, '');

            const email = document.getElementById('email').value.trim();
            if (!email) return setMsg(errBox, 'Ingresa tu email para enviar el reset.');

            try {
                await window.FirebaseLogin.forgotPassword(email);
                setMsg(okBox, 'Te enviamos un correo para restablecer tu contraseña (Firebase).');
            } catch (err) {
                setMsg(errBox, err.message || 'No se pudo enviar el correo de reset.');
            }
        });
    </script>
</x-guest-layout>


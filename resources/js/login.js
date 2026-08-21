document.addEventListener('DOMContentLoaded', () => {
    // ================================
    // TOGGLE PASSWORD
    // ================================
    const passwordInput = document.querySelector('#password');
    const togglePassword = document.querySelector('#togglePassword');

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            // Ganti icon mata
            togglePassword.textContent = isPassword ? '◉' : '◉';
            togglePassword.classList.toggle('active', isPassword);
        });
    }


    // ================================
    // LOGIN FORM
    // ================================
    const loginForm = document.querySelector('#loginForm');

    if (loginForm) {
        loginForm.addEventListener('submit', (event) => {
            const email = document.querySelector('#email');
            const password = document.querySelector('#password');

            let valid = true;

            // Reset error
            document.querySelectorAll('.input-error').forEach((error) => {
                error.remove();
            });

            document.querySelectorAll('.form-input').forEach((input) => {
                input.classList.remove('error');
            });


            // Validasi email
            if (!email.value.trim()) {
                showError(email, 'Email wajib diisi.');
                valid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'Format email tidak valid.');
                valid = false;
            }


            // Validasi password
            if (!password.value.trim()) {
                showError(password, 'Kata sandi wajib diisi.');
                valid = false;
            }


            if (!valid) {
                event.preventDefault();
                return;
            }

            // Loading button
            const submitButton = loginForm.querySelector(
                'button[type="submit"]'
            );

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.classList.add('loading');

                submitButton.dataset.originalText =
                    submitButton.innerHTML;

                submitButton.innerHTML = 'Memproses...';
            }
        });
    }


    // ================================
    // EMAIL VALIDATION
    // ================================
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }


    // ================================
    // SHOW ERROR
    // ================================
    function showError(input, message) {
        input.classList.add('error');

        const error = document.createElement('small');

        error.className = 'input-error';
        error.textContent = message;

        input.parentElement.appendChild(error);
    }


    // ================================
    // GOOGLE BUTTON
    // ================================
    const googleButton = document.querySelector('#googleLogin');

    if (googleButton) {
        googleButton.addEventListener('click', () => {
            /*
             * Untuk sementara tombol Google hanya tampilan.
             *
             * Nanti kalau Google OAuth sudah dipasang,
             * arahkan ke route Google login di sini.
             */

            console.log('Google Login clicked');
        });
    }


    // ================================
    // AUTO FOCUS EMAIL
    // ================================
    const emailInput = document.querySelector('#email');

    if (emailInput && !emailInput.value) {
        emailInput.focus();
    }
});
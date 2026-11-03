
document.addEventListener('DOMContentLoaded', function () {

    // SHOW / HIDE PASSWORD
    const passwordButtons = document.querySelectorAll(
        '[data-toggle-password]'
    );

    passwordButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const inputId = button.dataset.togglePassword;
            const passwordInput = document.getElementById(inputId);

            if (!passwordInput) return;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                button.textContent = '◉';
                button.setAttribute('aria-label', 'Hide password');
            } else {
                passwordInput.type = 'password';
                button.textContent = '◉';
                button.setAttribute('aria-label', 'Show password');
            }

        });

    });


    // GOOGLE LOGIN NOTICE
    const googleButton = document.querySelector(
        '[data-google-notice]'
    );

    if (googleButton) {

        googleButton.addEventListener('click', function () {

            const notice = document.getElementById('google-notice');

            if (notice) {
                notice.hidden = false;
            }

        });

    }


    // LOGIN ROLE SELECTION
    const roleOptions = document.querySelectorAll(
        'input[name="role"]'
    );

    roleOptions.forEach(function (role) {

        role.addEventListener('change', function () {

            console.log('Selected login role:', role.value);

        });

    });


    // FORM SUBMISSION VALIDATION
    const forms = document.querySelectorAll('form');

    forms.forEach(function (form) {

        form.addEventListener('submit', function () {

            const submitButton = form.querySelector(
                'button[type="submit"]'
            );

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.style.opacity = '0.7';
                submitButton.style.cursor = 'wait';
            }

        });

    });

});

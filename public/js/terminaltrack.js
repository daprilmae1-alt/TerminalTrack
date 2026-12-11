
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

/* ===== Append to public/js/terminaltrack.js ===== */
document.addEventListener('DOMContentLoaded', function () {
    // Expand / collapse sidebar groups
    document.querySelectorAll('[data-nav-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var li = btn.closest('li');
            var open = li.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    // Hamburger (mobile): add data-sidebar-toggle to the button in partials/topbar.blade.php
    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });
    });
});

/* ===== Append to the END of public/js/terminaltrack.js ===== */
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('.tt-tab[data-tab]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var name = tab.getAttribute('data-tab');
            tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
            document.querySelectorAll('[data-tab-panel]').forEach(function (p) {
                p.classList.toggle('is-active', p.getAttribute('data-tab-panel') === name);
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
  var burger = document.getElementById('burger');
  if (!burger) return;

  burger.addEventListener('click', function () {
    document.body.classList.toggle(window.innerWidth > 820 ? 'collapsed' : 'open');
  });
});
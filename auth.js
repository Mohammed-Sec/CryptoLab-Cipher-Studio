document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.auth-tab');
    const panels = document.querySelectorAll('.auth-panel');
    const messageBox = document.getElementById('authMessage');

    const showPanel = (panelId) => {
        tabs.forEach((tab) => {
            tab.classList.toggle('active', tab.dataset.show === panelId);
        });
        panels.forEach((panel) => {
            panel.classList.toggle('active', panel.id === panelId);
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => showPanel(tab.dataset.show));
    });

    // if "?form=register"
    const requestedForm = new URLSearchParams(window.location.search).get('form');
    if (requestedForm === 'register') {
        showPanel('registerPanel');
    }

    // The page is static HTML, so it requests a session CSRF token from PHP.
    fetch('auth.php?action=state', {
        method: 'GET',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
    })
        .then((response) => {
            if (!response.ok) throw new Error('Could not load account session.');
            return response.json();
        })
        .then((data) => {
            if (typeof data.csrf_token === 'string') {
                document.querySelectorAll('input[name="csrf_token"]').forEach((input) => {
                    input.value = data.csrf_token;
                });
            }

            if (data.authenticated) {
                window.location.replace('studio.php');
                return;
            }

            // to prevent user to send requiest before he get CRSF token
            document.querySelectorAll('.auth-form button[type="submit"]').forEach((button) => {
                button.disabled = false;
            });

            // messages from he server
            if (data.flash && typeof data.flash.message === 'string') {
                messageBox.textContent = data.flash.message;
                messageBox.classList.add(data.flash.type === 'error' ? 'error' : 'info');
                messageBox.hidden = false;
                if (data.flash.form === 'register') showPanel('registerPanel');
            }
        })
        .catch(() => {
            messageBox.textContent = 'Unable to connect to the server. Make sure Apache and MySQL are running, then refresh the page.';
            messageBox.classList.add('error');
            messageBox.hidden = false;
        });

    const registerForm = document.getElementById('registerForm');
    const password = document.getElementById('registerPassword');

    if (registerForm && password) {
        registerForm.addEventListener('submit', (event) => {
            const passwordLength = new TextEncoder().encode(password.value).length;
            // because bcrypt limit in PHP hashing
            if (passwordLength < 8 || passwordLength > 72) {
                event.preventDefault();
                password.setCustomValidity('Password must contain between 8 and 72 bytes.');
                password.reportValidity();
            }
        });

        password.addEventListener('input', () => password.setCustomValidity(''));
    }
});

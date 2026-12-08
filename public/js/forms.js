document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');

    forms.forEach(function (form) {
        form.addEventListener('submit', function () {
            if (!form.checkValidity()) {
                return;
            }

            const buttons = form.querySelectorAll(
                'button[type="submit"], button:not([type])'
            );

            buttons.forEach(function (button) {
                button.disabled = true;

                if (!button.dataset.originalText) {
                    button.dataset.originalText = button.textContent;
                }

                button.textContent = 'Enregistrement...';
            });
        });
    });
});
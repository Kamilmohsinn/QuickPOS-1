// QuickPOS - pricing CTA: pre-fill the contact message with the chosen plan.
(function () {
    'use strict';

    document.querySelectorAll('[data-plan]').forEach(function (button) {
        button.addEventListener('click', function () {
            var message = document.getElementById('message');
            if (message && message.value.trim() === '') {
                message.value = 'Hi QuickPOS team, I am interested in the ' +
                    button.getAttribute('data-plan') + ' plan. Please contact me with next steps.';
            }
        });
    });
})();

(function () {
    'use strict';

    // Grafik im Reiter aus dem GARAN Fenster kopieren
    document.querySelectorAll('img[data-mgd-copy]').forEach(function (img) {
        var quelle = document.querySelector('#' + img.getAttribute('data-mgd-copy') + ' .mgd-garan__label img');
        if (quelle) {
            img.src = quelle.getAttribute('src');
        }
    });

    document.addEventListener('click', function (event) {
        // X Button
        var close = event.target.closest('[data-mgd-dialog-close]');
        if (close) {
            event.preventDefault();
            close.closest('dialog').close();
            return;
        }
        var trigger = event.target.closest('[data-mgd-dialog-open]');
        if (!trigger) {
            return;
        }
        event.preventDefault();
        var dialog = document.getElementById(trigger.getAttribute('data-mgd-dialog-open'));
        if (dialog && typeof dialog.showModal === 'function') {
            trigger.setAttribute('aria-expanded', 'true');
            dialog.showModal();
            dialog.addEventListener('close', function onClose() {
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
                dialog.removeEventListener('close', onClose);
            });
        }
    });
}());

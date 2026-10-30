(function () {
    'use strict';
    function syncLock() {
        document.body.classList.toggle('ip-modal-open', Boolean(document.querySelector('.ip-dialog[open]')));
    }
    function openDialog(dialog) {
        if (!dialog || dialog.open) return;
        dialog.showModal();
        syncLock();
    }
    document.querySelectorAll('[data-ip-dialog]').forEach(function (button) {
        button.addEventListener('click', function () {
            openDialog(document.getElementById(button.dataset.ipDialog));
        });
    });
    document.querySelectorAll('.ip-dialog').forEach(function (dialog) {
        dialog.querySelectorAll('[data-ip-close]').forEach(function (button) {
            button.addEventListener('click', function () { dialog.close(); });
        });
        dialog.addEventListener('close', syncLock);
        dialog.addEventListener('click', function (event) {
            if (event.target !== dialog) return;
            var bounds = dialog.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
        });
    });
    document.querySelectorAll('[data-ip-cover]').forEach(function (cover) {
        function fallback() {
            cover.hidden = true;
            var alternative = cover.parentElement.querySelector('[data-ip-fallback]');
            if (alternative) alternative.hidden = false;
        }
        cover.addEventListener('error', fallback);
        if (cover.complete && cover.naturalWidth === 0) fallback();
    });
    openDialog(document.querySelector('.ip-dialog[data-auto-open]'));
}());

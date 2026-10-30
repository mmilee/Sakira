(function () {
    'use strict';
    function syncLock() {
        document.body.classList.toggle('pd-modal-open', Boolean(document.querySelector('.pd-dialog[open]')));
    }
    function openDialog(dialog) {
        if (!dialog || dialog.open) return;
        dialog.showModal();
        syncLock();
    }
    document.querySelectorAll('[data-pd-dialog]').forEach(function (button) {
        button.addEventListener('click', function () {
            openDialog(document.getElementById(button.dataset.pdDialog));
        });
    });
    document.querySelectorAll('.pd-dialog').forEach(function (dialog) {
        dialog.querySelectorAll('[data-pd-close]').forEach(function (button) {
            button.addEventListener('click', function () { dialog.close(); });
        });
        dialog.addEventListener('close', syncLock);
        dialog.addEventListener('click', function (event) {
            if (event.target !== dialog) return;
            var bounds = dialog.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
        });
    });
    document.querySelectorAll('[data-pd-cover]').forEach(function (cover) {
        function fallback() {
            cover.hidden = true;
            var alternative = cover.parentElement.querySelector('[data-pd-fallback]');
            if (alternative) alternative.hidden = false;
        }
        cover.addEventListener('error', fallback);
        if (cover.complete && cover.naturalWidth === 0) fallback();
    });
    document.querySelectorAll('[data-pd-file]').forEach(function (input) {
        input.addEventListener('change', function () {
            var file = input.files[0];
            var message = file && file.size > 2 * 1024 * 1024 ? 'Ukuran sampul maksimal 2 MB.' : '';
            input.setCustomValidity(message);
            var notice = input.closest('form').querySelector('[data-pd-file-error]');
            notice.textContent = message;
            notice.hidden = !message;
        });
    });
    openDialog(document.querySelector('.pd-dialog[data-auto-open]'));
}());

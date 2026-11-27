(function () {
    'use strict';

    function initDiscount(root) {
        var input = root.querySelector('input[name="code"]');

        if (input) {
            input.addEventListener('input', function () {
                this.value = this.value
                    .toUpperCase()
                    .replace(/[^A-Z0-9-]/g, '');
            });
        }

        root.querySelectorAll('.om-discount__copy').forEach(function (button) {
            button.addEventListener('click', function () {
                var code = button.getAttribute('data-copy') || '';

                if (!code || !navigator.clipboard) {
                    return;
                }

                navigator.clipboard.writeText(code).then(function () {
                    var original = button.textContent;
                    var copied = button.getAttribute('data-copied') || 'Скопировано';

                    button.textContent = copied;

                    window.setTimeout(function () {
                        button.textContent = original;
                    }, 1500);
                });
            });
        });

        root.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                var button = form.querySelector('button[type="submit"]');

                if (button) {
                    button.disabled = true;
                }
            });
        });
    }

    document.querySelectorAll('.om-discount').forEach(initDiscount);
})();

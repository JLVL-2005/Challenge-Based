/**
 * Biblioteca Académica — comportamiento del cliente.
 * La validación del servidor sigue siendo la fuente de verdad.
 */
(function () {
    'use strict';

    /**
     * Valida el dígito verificador de un ISBN-13.
     */
    function isValidIsbn13(value) {
        if (!/^\d{13}$/.test(value)) {
            return false;
        }

        var sum = 0;
        for (var i = 0; i < 12; i++) {
            sum += parseInt(value.charAt(i), 10) * (i % 2 === 0 ? 1 : 3);
        }

        var check = (10 - (sum % 10)) % 10;
        return check === parseInt(value.charAt(12), 10);
    }

    /**
     * Formulario de libro: validación Bootstrap + ISBN + vista previa.
     */
    document.querySelectorAll('form[data-book-form]').forEach(function (form) {
        var isbnInput = form.querySelector('input[name="isbn"]');
        var counter = form.querySelector('#isbnCounter');

        function updateIsbn() {
            if (!isbnInput) {
                return;
            }

            var digits = isbnInput.value.replace(/\D+/g, '').slice(0, 13);
            if (isbnInput.value !== digits) {
                isbnInput.value = digits;
            }

            if (counter) {
                var template = counter.getAttribute('data-template') || ':count/13';
                counter.textContent = template.replace('__COUNT__', String(digits.length));
            }

            if (digits.length === 0) {
                isbnInput.setCustomValidity('');
                return;
            }

            if (digits.length !== 13) {
                isbnInput.setCustomValidity(isbnInput.getAttribute('data-msg-format') || 'ISBN must have 13 digits.');
                return;
            }

            if (!isValidIsbn13(digits)) {
                isbnInput.setCustomValidity(isbnInput.getAttribute('data-msg-checksum') || 'Invalid ISBN check digit.');
                return;
            }

            isbnInput.setCustomValidity('');
        }

        if (isbnInput) {
            isbnInput.addEventListener('input', updateIsbn);
            updateIsbn();
        }

        form.addEventListener('submit', function (event) {
            updateIsbn();

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');

                var firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
                return;
            }

            form.classList.add('was-validated');
        });

        // Vista previa en vivo.
        var previewTitle = form.querySelector('#previewTitle');
        var previewAuthor = form.querySelector('#previewAuthor');
        var previewCategory = form.querySelector('#previewCategory');
        var previewStatus = form.querySelector('#previewStatus');
        var titleInput = form.querySelector('#titulo');
        var authorInput = form.querySelector('#autor');
        var categoryInput = form.querySelector('#categoria');
        var statusInput = form.querySelector('#estado');

        function updatePreview() {
            if (previewTitle && titleInput) {
                previewTitle.textContent = titleInput.value.trim() || previewTitle.getAttribute('data-empty') || '—';
            }
            if (previewAuthor && authorInput) {
                previewAuthor.textContent = authorInput.value.trim() || previewAuthor.getAttribute('data-empty') || '—';
            }
            if (previewCategory && categoryInput) {
                var categoryOption = categoryInput.options[categoryInput.selectedIndex];
                previewCategory.textContent = categoryOption ? categoryOption.text : '—';
            }
            if (previewStatus && statusInput) {
                var statusOption = statusInput.options[statusInput.selectedIndex];
                previewStatus.textContent = statusOption ? statusOption.text : '—';
                previewStatus.className = 'badge rounded-pill text-bg-' + statusBadgeClass(statusInput.value);
            }
        }

        function statusBadgeClass(value) {
            switch (value) {
                case 'Disponible':
                    return 'success';
                case 'Prestado':
                    return 'warning';
                case 'Reservado':
                    return 'info';
                case 'En reparación':
                    return 'secondary';
                default:
                    return 'secondary';
            }
        }

        [titleInput, authorInput, categoryInput, statusInput].forEach(function (input) {
            if (input) {
                input.addEventListener('input', updatePreview);
                input.addEventListener('change', updatePreview);
            }
        });
        updatePreview();
    });

    /**
     * Modal de confirmación de eliminación.
     */
    var deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) {
                return;
            }

            var idField = deleteModal.querySelector('#deleteId');
            var titleField = deleteModal.querySelector('#deleteBookTitle');
            var messageField = deleteModal.querySelector('#deleteBookMessage');

            if (idField) {
                idField.value = button.getAttribute('data-delete-id') || '';
            }
            if (titleField) {
                titleField.textContent = button.getAttribute('data-delete-title') || '';
            }
            if (messageField) {
                messageField.textContent = button.getAttribute('data-delete-message') || '';
            }
        });
    }

    /**
     * Cierre automático de mensajes de éxito e información.
     */
    document.querySelectorAll('.app-alert.alert-success, .app-alert.alert-info').forEach(function (alert) {
        window.setTimeout(function () {
            if (window.bootstrap && bootstrap.Alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }
        }, 7000);
    });

    /**
     * Botón para volver arriba.
     */
    var backToTop = document.getElementById('backToTop');
    if (backToTop) {
        function toggleBackToTop() {
            backToTop.classList.toggle('is-visible', window.scrollY > 320);
        }

        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();

        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /**
     * Tooltips de Bootstrap.
     */
    if (window.bootstrap && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
            bootstrap.Tooltip.getOrCreateInstance(element);
        });
    }
})();

(function (window, document) {
    'use strict';

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getSwal() {
        return window.Swal;
    }

    function getBaseOptions() {
        return {
            confirmButtonText: 'Aceptar',
            buttonsStyling: false,
            customClass: {
                popup: 'swal-livenza-popup',
                title: 'swal-livenza-title',
                htmlContainer: 'swal-livenza-html',
                confirmButton: 'swal-livenza-confirm',
                cancelButton: 'swal-livenza-cancel',
                actions: 'swal-livenza-actions',
                icon: 'swal-livenza-icon'
            }
        };
    }

    function fire(options) {
        var Swal = getSwal();
        if (!Swal) {
            return Promise.resolve();
        }

        return Swal.fire(Object.assign(getBaseOptions(), options || {}));
    }

    function toast(options) {
        var Swal = getSwal();
        if (!Swal) {
            return Promise.resolve();
        }

        return Swal.fire(Object.assign(getBaseOptions(), {
            toast: true,
            position: 'bottom-start',
            showConfirmButton: false,
            timer: 3200,
            timerProgressBar: true,
            customClass: Object.assign({}, getBaseOptions().customClass, {
                popup: 'swal-livenza-toast',
                title: 'swal-livenza-toast-title',
                htmlContainer: 'swal-livenza-toast-html'
            })
        }, options || {}));
    }

    function consumeAlertData(data) {
        if (!data) {
            return;
        }

        if (data.success) {
            toast({
                icon: 'success',
                title: 'Operación exitosa',
                text: data.success
            });
        }

        if (Array.isArray(data.errors) && data.errors.length) {
            fire({
                icon: 'error',
                title: 'Revisa la información',
                html: data.errors.map(function (message) {
                    return '<div class="swal-livenza-line">' + escapeHtml(message) + '</div>';
                }).join('')
            });
            return;
        }

        if (data.error) {
            fire({
                icon: 'error',
                title: 'Ocurrió un problema',
                text: data.error
            });
            return;
        }

        if (data.warning) {
            fire({
                icon: 'warning',
                title: 'Atención',
                text: data.warning
            });
            return;
        }

        if (data.info) {
            fire({
                icon: 'info',
                title: 'Información',
                text: data.info
            });
        }
    }

    function consumeAlertDataFromElement(elementId) {
        var element = document.getElementById(elementId);
        if (!element) {
            return;
        }

        try {
            consumeAlertData(JSON.parse(element.textContent));
        } catch (error) {
            console.error('No se pudo leer la configuracion de alertas.', error);
        }
    }

    function bindDeleteConfirmations(root) {
        var scope = root || document;
        var forms = scope.querySelectorAll('form[data-livenza-confirm]');

        forms.forEach(function (form) {
            if (form.dataset.livenzaBound === 'true') {
                return;
            }

            form.dataset.livenzaBound = 'true';

            form.addEventListener('submit', function (event) {
                if (form.dataset.livenzaConfirmed === 'true') {
                    form.dataset.livenzaConfirmed = 'false';
                    return;
                }

                event.preventDefault();

                var confirmType = form.dataset.livenzaConfirm || 'default';
                var defaultTitle = 'Confirmar acción';
                var defaultText = '¿Deseas continuar?';
                var defaultConfirmButton = 'Sí, continuar';

                if (confirmType === 'delete') {
                    defaultTitle = 'Confirmar eliminación';
                    defaultText = 'Esta acción no se puede deshacer.';
                    defaultConfirmButton = 'Sí, eliminar';
                }

                if (confirmType === 'logout') {
                    defaultTitle = 'Cerrar sesión';
                    defaultText = 'Tu sesión actual se cerrará inmediatamente.';
                    defaultConfirmButton = 'Sí, cerrar sesión';
                }

                fire({
                    icon: 'warning',
                    title: form.dataset.confirmTitle || defaultTitle,
                    text: form.dataset.confirmText || defaultText,
                    showCancelButton: true,
                    confirmButtonText: form.dataset.confirmButton || defaultConfirmButton,
                    cancelButtonText: form.dataset.cancelButton || 'Cancelar'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.dataset.livenzaConfirmed = 'true';
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                });
            });
        });
    }

    window.LivenzaAlerts = {
        fire: fire,
        toast: toast,
        consumeAlertData: consumeAlertData,
        consumeAlertDataFromElement: consumeAlertDataFromElement,
        bindDeleteConfirmations: bindDeleteConfirmations
    };
})(window, document);
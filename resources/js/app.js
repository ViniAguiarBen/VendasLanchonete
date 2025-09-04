import './bootstrap';

// Prevenção global de duplo envio e overlay de loading
document.addEventListener('DOMContentLoaded', () => {
    const overlayElement = document.getElementById('loadingOverlay');

    function showLoadingOverlay() {
        if (overlayElement) {
            overlayElement.classList.add('show');
            overlayElement.setAttribute('aria-hidden', 'false');
        }
    }

    function hideLoadingOverlay() {
        if (overlayElement) {
            overlayElement.classList.remove('show');
            overlayElement.setAttribute('aria-hidden', 'true');
        }
    }

    // Exibir overlay em mudanças de página
    window.addEventListener('beforeunload', () => {
        showLoadingOverlay();
    });

    // Prevenir duplo envio de qualquer formulário
    document.addEventListener('submit', (event) => {
        const targetElement = event.target;
        if (!(targetElement instanceof HTMLFormElement)) {
            return;
        }

        const formElement = targetElement;
        if (formElement.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        formElement.dataset.submitting = 'true';

        // Desabilitar controles de submit para evitar múltiplos envios
        const submitControls = formElement.querySelectorAll('button[type="submit"], input[type="submit"]');
        submitControls.forEach((control) => {
            try {
                control.disabled = true;
                control.classList.add('opacity-60', 'cursor-not-allowed');
            } catch (_) {
                // ignore
            }
        });

        showLoadingOverlay();
    }, true);

    // Integração opcional com axios, caso existam requisições AJAX
    if (window.axios) {
        let activeAxiosRequests = 0;
        const onStart = () => {
            activeAxiosRequests += 1;
            showLoadingOverlay();
        };
        const onEnd = () => {
            activeAxiosRequests = Math.max(0, activeAxiosRequests - 1);
            if (activeAxiosRequests === 0) {
                hideLoadingOverlay();
            }
        };

        window.axios.interceptors.request.use((config) => {
            onStart();
            return config;
        }, (error) => {
            onEnd();
            return Promise.reject(error);
        });

        window.axios.interceptors.response.use((response) => {
            onEnd();
            return response;
        }, (error) => {
            onEnd();
            return Promise.reject(error);
        });
    }
});

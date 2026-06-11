(function () {
    const modal = document.getElementById('contributionModal');
    const valueInput = document.getElementById('valor');
    const pixKey = document.getElementById('pixKey');
    const copyFeedback = document.getElementById('copyFeedback');

    function formatBRL(value) {
        if (!value) {
            return '';
        }

        return Number(value).toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });
    }

    function openModal(value) {
        if (!modal) {
            return;
        }

        valueInput.value = value ? formatBRL(value) : '';
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        setTimeout(() => valueInput.focus(), 80);
    }

    function closeModal() {
        if (!modal) {
            return;
        }

        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        if (copyFeedback) {
            copyFeedback.textContent = '';
        }
    }

    document.querySelectorAll('[data-open-modal]').forEach((button) => {
        button.addEventListener('click', () => openModal(button.dataset.value || ''));
    });

    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    if (valueInput) {
        valueInput.addEventListener('blur', () => {
            const numeric = valueInput.value
                .replace(/[^\d,.-]/g, '')
                .replace(/\./g, '')
                .replace(',', '.');

            const amount = Number(numeric);
            if (Number.isFinite(amount) && amount > 0) {
                valueInput.value = formatBRL(amount);
            }
        });
    }

    const copyButton = document.querySelector('[data-copy-pix]');
    if (copyButton && pixKey) {
        copyButton.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(pixKey.textContent.trim());
                copyFeedback.textContent = 'Chave copiada!';
            } catch (error) {
                copyFeedback.textContent = 'Copie manualmente a chave acima.';
            }
        });
    }
})();

/**
 * Diálogo de confirmação do Studio (elemento <dialog> nativo).
 *
 * @returns {Promise<boolean>} true se o usuário confirmar.
 */
export function confirmDialog({ title, message, confirmLabel = 'Confirmar', cancelLabel = 'Cancelar', danger = false }) {
    return new Promise((resolve) => {
        const dialog = document.createElement('dialog');
        const heading = document.createElement('h2');
        const text = document.createElement('p');
        const actions = document.createElement('div');
        const cancel = document.createElement('button');
        const confirm = document.createElement('button');

        dialog.className = 'studio-dialog';
        heading.className = 'studio-dialog__title';
        heading.textContent = title;
        text.className = 'studio-dialog__text';
        text.textContent = message;
        actions.className = 'studio-dialog__actions';

        cancel.type = 'button';
        cancel.className = 'studio-btn';
        cancel.textContent = cancelLabel;
        cancel.value = 'cancel';

        confirm.type = 'button';
        confirm.className = danger ? 'studio-btn studio-btn--danger' : 'studio-btn studio-btn--primary';
        confirm.textContent = confirmLabel;
        confirm.value = 'confirm';

        actions.append(cancel, confirm);
        dialog.append(heading, text, actions);
        document.body.append(dialog);

        cancel.addEventListener('click', () => dialog.close('cancel'));
        confirm.addEventListener('click', () => dialog.close('confirm'));
        dialog.addEventListener('close', () => {
            resolve(dialog.returnValue === 'confirm');
            dialog.remove();
        });

        dialog.showModal();
        cancel.focus();
    });
}

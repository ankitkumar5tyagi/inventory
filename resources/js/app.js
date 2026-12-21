import './bootstrap';

const status = document.getElementById('status');
const statusbox = document.getElementById('statusbox');
if (status && statusbox) {
    const updateStatus = () => {
        status.innerText = statusbox.checked ? 'Active' : 'Inactive';
        status.style.color = statusbox.checked ? '#15803d' : '#dc2626';
    };
    updateStatus();
    statusbox.addEventListener('change', updateStatus);
}

const menuButton = document.getElementById('menuButton');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const closeSidebar = () => {
    sidebar?.classList.remove('open');
    sidebarOverlay?.classList.remove('open');
    menuButton?.setAttribute('aria-expanded', 'false');
};
menuButton?.addEventListener('click', () => {
    const isOpen = sidebar?.classList.toggle('open');
    sidebarOverlay?.classList.toggle('open', isOpen);
    menuButton.setAttribute('aria-expanded', String(isOpen));
});
sidebarOverlay?.addEventListener('click', closeSidebar);

document.querySelectorAll('.flash-close').forEach((button) => {
    button.addEventListener('click', () => button.closest('.flash-message')?.remove());
});

const tableSearch = document.getElementById('tableSearch');
tableSearch?.addEventListener('input', (event) => {
    const query = event.target.value.trim().toLowerCase();
    document.querySelectorAll('table tbody tr').forEach((row) => {
        row.style.display = !query || row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
});



const inlineCreateForms = [
    {
        buttonId: 'addUOMButton',
        dialogId: 'uomDialog',
        cancelButtonId: 'cancelUOMButton',
        formId: 'uomQuickForm',
        selectId: 'uom_id',
        errorId: 'uomFormError',
        saveButtonId: 'saveUOMButton',
        label: 'UOM',
    },
    {
        buttonId: 'addGroupButton',
        dialogId: 'groupDialog',
        cancelButtonId: 'cancelGroupButton',
        formId: 'groupQuickForm',
        selectId: 'group_id',
        errorId: 'groupFormError',
        saveButtonId: 'saveGroupButton',
        label: 'group',
    },
    {
        buttonId: 'addCategoryButton',
        dialogId: 'categoryDialog',
        cancelButtonId: 'cancelCategoryButton',
        formId: 'categoryQuickForm',
        selectId: 'category_id',
        errorId: 'categoryFormError',
        saveButtonId: 'saveCategoryButton',
        label: 'category',
    },
    {
        buttonId: 'addGodownButton',
        dialogId: 'godownDialog',
        cancelButtonId: 'cancelGodownButton',
        formId: 'godownQuickForm',
        selectId: 'godown_id',
        errorId: 'godownFormError',
        saveButtonId: 'saveGodownButton',
        label: 'godown',
    },
];

inlineCreateForms.forEach((config) => {
    const button = document.getElementById(config.buttonId);
    if (!button) return;

    const dialog = document.getElementById(config.dialogId);
    const cancelButton = document.getElementById(config.cancelButtonId);
    const form = document.getElementById(config.formId);
    const select = document.getElementById(config.selectId);
    const error = document.getElementById(config.errorId);
    const saveButton = document.getElementById(config.saveButtonId);

    if (!dialog || !cancelButton || !form || !select || !error || !saveButton) {
        console.error(`Inline create UI for ${config.label} is incomplete.`);
        return;
    }

    button.addEventListener('click', () => {
        form.reset();
        error.textContent = '';
        error.hidden = true;
        dialog.showModal();
    });

    cancelButton.addEventListener('click', () => dialog.close());

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        error.textContent = '';
        error.hidden = true;
        saveButton.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            const data = await response.json();

            if (!response.ok) {
                const validationError = Object.values(data.errors || {}).flat()[0];
                error.textContent = validationError || data.message || `Could not save ${config.label}. Please try again.`;
                error.hidden = false;
                return;
            }

            if (data.id == null || typeof data.name !== 'string') {
                throw new Error(`Invalid ${config.label} response.`);
            }

            select.add(new Option(data.name, data.id, true, true));
            dialog.close();
        } catch {
            error.textContent = `Could not save ${config.label}. Check your connection and try again.`;
            error.hidden = false;
        } finally {
            saveButton.disabled = false;
        }
    });
});
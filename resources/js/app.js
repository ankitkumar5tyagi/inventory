import './bootstrap';

// Keep the item form's status label aligned with its active checkbox.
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

// Handle the responsive navigation and dismissible flash messages.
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

// Update the UOM field whenever an item is selected on a voucher form.
window.updateUOM = (select) => {
    if (!select) return;
    const uom = select.selectedOptions[0]?.dataset.uom || '';
    const row = select.closest('.voucherItem-row');
    const uomInput = row
        ? row.querySelector('.uom-input')
        : document.getElementById('uom');
    if (uomInput) uomInput.value = uom;
};

// Filter visible rows in the current data table.
const tableSearch = document.getElementById('tableSearch');
tableSearch?.addEventListener('input', (event) => {
    const query = event.target.value.trim().toLowerCase();
    document.querySelectorAll('table tbody tr').forEach((row) => {
        row.style.display = !query || row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
});

// Add responsive labels to data and key-value tables.
document.querySelectorAll('.main-content table').forEach((table) => {
    const headers = Array.from(table.querySelectorAll('thead tr:last-child th'))
        .map((header) => header.textContent.trim());
    const detailRows = Array.from(table.querySelectorAll('tbody tr'));

    if (!headers.length) {
        const hasRowLabels = detailRows.some((row) => row.querySelector('th'));
        if (!hasRowLabels) return;

        table.parentElement?.classList.add('responsive-table-container');
        detailRows.forEach((row) => {
            const label = row.querySelector('th')?.textContent.trim();
            row.querySelectorAll('td').forEach((cell) => {
                if (label) cell.dataset.label = label;
            });
        });
        return;
    }

    table.parentElement?.classList.add('responsive-table-container');
    detailRows.forEach((row) => {
        Array.from(row.cells).forEach((cell, index) => {
            if (!cell.hasAttribute('colspan') && headers[index]) {
                cell.dataset.label = headers[index];
            }
        });
    });
});

document.querySelectorAll('[data-bulk-delete-form]').forEach((form) => {
    const formId = form.id;
    const selections = Array.from(document.querySelectorAll(`[data-bulk-delete-for="${formId}"]`));
    const selectAll = document.querySelector(`[data-bulk-select-all="${formId}"]`);
    const submit = form.querySelector('button[type="submit"]');

    const updateSelectionState = () => {
        const selectedCount = selections.filter((checkbox) => checkbox.checked).length;
        if (submit) submit.disabled = selectedCount === 0;
        if (selectAll) {
            selectAll.checked = selections.length > 0 && selectedCount === selections.length;
            selectAll.indeterminate = selectedCount > 0 && selectedCount < selections.length;
        }
    };

    selections.forEach((checkbox) => checkbox.addEventListener('change', updateSelectionState));
    selectAll?.addEventListener('change', () => {
        selections.forEach((checkbox) => {
            checkbox.checked = selectAll.checked;
        });
        updateSelectionState();
    });

    form.addEventListener('submit', (event) => {
        const selectedCount = selections.filter((checkbox) => checkbox.checked).length;
        if (selectedCount === 0 || !window.confirm(`Delete ${selectedCount} selected record(s)? Records in use will be skipped.`)) {
            event.preventDefault();
        }
    });

    updateSelectionState();
});

// Keep row-level navigation from intercepting nested controls.
document.querySelectorAll('tbody tr[onclick] a, tbody tr[onclick] button').forEach((element) => {
    element.addEventListener('click', (event) => event.stopPropagation());
});

// Build and submit the nested quick-create dialog.
const quickCreateDialog = document.getElementById('quickCreateDialog');
const quickCreateForm = document.getElementById('quickCreateForm');
const quickCreateFields = document.getElementById('quickCreateFields');
const quickCreateTitle = document.getElementById('quickCreateTitle');
const quickCreateHelp = document.getElementById('quickCreateHelp');
const quickCreateError = document.getElementById('quickCreateError');
const quickCreateSave = document.getElementById('quickCreateSave');
const quickCreateStack = [];
let activeQuickCreate = null;

const quickCreateFieldValue = (formState, field) => (
    formState[field.name] ?? field.default ?? field.value ?? ''
);

function renderQuickCreateFields(fields, formState = {}) {
    quickCreateFields.replaceChildren();

    fields.forEach((field) => {
        const value = quickCreateFieldValue(formState, field);

        if (field.type === 'hidden') {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = field.name;
            input.value = value;
            quickCreateFields.appendChild(input);
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'inputdiv';

        if (field.type === 'static') {
            const label = document.createElement('span');
            label.className = 'input-label';
            label.textContent = field.label;
            const content = document.createElement('span');
            content.textContent = field.value;
            wrapper.append(label, content);
            quickCreateFields.appendChild(wrapper);
            return;
        }

        const label = document.createElement('label');
        const inputId = `quick-create-${field.name.replace(/[^a-zA-Z0-9_-]/g, '-')}`;
        label.htmlFor = inputId;
        label.textContent = field.label;
        wrapper.appendChild(label);

        if (field.type === 'select') {
            const selectWrap = document.createElement('div');
            selectWrap.className = 'select-with-action';
            const select = document.createElement('select');
            select.id = inputId;
            select.name = field.name;
            select.required = Boolean(field.required);
            select.add(new Option(`Select ${field.label}`, ''));
            (field.options || []).forEach((optionData) => {
                const option = new Option(optionData.label, optionData.value);
                if (optionData.uom) option.dataset.uom = optionData.uom;
                select.add(option);
            });
            select.value = String(value);
            selectWrap.appendChild(select);

            if (field.quickCreate) {
                const addButton = document.createElement('button');
                addButton.className = 'btn btn-secondary quick-add-button';
                addButton.type = 'button';
                addButton.dataset.quickCreateEntity = field.quickCreate;
                if (field.quickCreateDefaultType) {
                    addButton.dataset.quickCreateDefaultType = field.quickCreateDefaultType;
                }
                addButton.textContent = `+ Add ${field.quickCreateLabel || field.label}`;
                selectWrap.appendChild(addButton);
            }

            select.addEventListener('change', () => {
                if (field.syncUomTo) {
                    const target = Array.from(quickCreateForm.elements)
                        .find((element) => element.name === field.syncUomTo);
                    if (target) target.value = select.selectedOptions[0]?.dataset.uom || '';
                }
            });
            wrapper.appendChild(selectWrap);
        } else if (field.type === 'textarea') {
            const textarea = document.createElement('textarea');
            textarea.id = inputId;
            textarea.name = field.name;
            textarea.required = Boolean(field.required);
            textarea.value = value;
            wrapper.appendChild(textarea);
        } else if (field.type === 'checkbox') {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = field.name;
            hidden.value = '0';
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.id = inputId;
            checkbox.name = field.name;
            checkbox.value = '1';
            checkbox.checked = String(value) === '1' || String(value) === 'true';
            wrapper.append(hidden, checkbox);
        } else {
            const input = document.createElement('input');
            input.type = field.type || 'text';
            input.id = inputId;
            input.name = field.name;
            input.required = Boolean(field.required);
            if (field.maxLength) input.maxLength = field.maxLength;
            if (field.min != null) input.min = field.min;
            if (field.max != null) input.max = field.max;
            if (field.step != null) input.step = field.step;
            input.value = value;
            wrapper.appendChild(input);
        }

        quickCreateFields.appendChild(wrapper);
    });
}

function quickCreateFormState() {
    return Object.fromEntries(new FormData(quickCreateForm).entries());
}

function restoreQuickCreateFrame(frame, addedOption = null) {
    if (addedOption) {
        const field = frame.config.fields.find((item) => item.name === frame.childTargetName);
        if (field) {
            field.options = field.options || [];
            field.options = field.options.filter((option) => String(option.value) !== String(addedOption.value));
            field.options.push(addedOption);
            frame.formState[frame.childTargetName] = addedOption.value;
        }
    }

    activeQuickCreate = {
        entity: frame.entity,
        config: frame.config,
        destination: frame.destination,
    };
    quickCreateTitle.textContent = `Add ${frame.config.title}`;
    quickCreateHelp.textContent = 'Create this record and it will be selected in the form.';
    quickCreateSave.disabled = false;
    quickCreateSave.textContent = 'Save and Select';
    quickCreateError.hidden = true;
    renderQuickCreateFields(frame.config.fields, frame.formState);
    quickCreateDialog.showModal();
}

async function openQuickCreate(entity, destination, defaultType = '') {
    if (quickCreateDialog.open && activeQuickCreate) {
        quickCreateStack.push({
            entity: activeQuickCreate.entity,
            config: activeQuickCreate.config,
            destination: activeQuickCreate.destination,
            formState: quickCreateFormState(),
            childTargetName: destination.fieldName,
        });
        quickCreateDialog.close();
    }

    activeQuickCreate = null;
    quickCreateFields.replaceChildren();
    quickCreateError.hidden = true;
    quickCreateTitle.textContent = `Loading ${entity}…`;
    quickCreateHelp.textContent = '';
    quickCreateSave.disabled = true;
    quickCreateDialog.showModal();

    const configUrl = `${quickCreateDialog.dataset.configUrl}/${encodeURIComponent(entity)}`;
    const url = defaultType
        ? `${configUrl}?default_type=${encodeURIComponent(defaultType)}`
        : configUrl;

    try {
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        const config = await response.json();
        if (!response.ok) throw new Error(config.message || 'Could not load the add form.');

        activeQuickCreate = { entity, config, destination };
        quickCreateTitle.textContent = `Add ${config.title}`;
        quickCreateHelp.textContent = 'Create this record and it will be selected in the form.';
        quickCreateSave.disabled = false;
        renderQuickCreateFields(config.fields);
    } catch (error) {
        quickCreateError.textContent = error.message || 'Could not load the add form. Please try again.';
        quickCreateError.hidden = false;
    }
}

function quickCreateSelectFor(button) {
    const targetId = button.dataset.quickCreateTarget;
    if (targetId) return document.getElementById(targetId);
    return button.closest('.select-with-action')?.querySelector('select');
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-quick-create-entity]');
    if (!button) return;

    const select = quickCreateSelectFor(button);
    if (!select) {
        console.error('Quick-create button has no associated dropdown.');
        return;
    }

    const destination = quickCreateDialog.open
        ? { type: 'modal', fieldName: select.name }
        : { type: 'external', select };
    openQuickCreate(
        button.dataset.quickCreateEntity,
        destination,
        button.dataset.quickCreateDefaultType || '',
    );
});

function closeQuickCreate() {
    quickCreateDialog.close();
    activeQuickCreate = null;
    const parent = quickCreateStack.pop();
    if (parent) restoreQuickCreateFrame(parent);
}

document.getElementById('quickCreateCancel')?.addEventListener('click', closeQuickCreate);
document.getElementById('quickCreateClose')?.addEventListener('click', closeQuickCreate);
quickCreateDialog?.addEventListener('cancel', (event) => {
    event.preventDefault();
    closeQuickCreate();
});

const userAddButton = document.querySelector('[data-user-options-url]');
if (userAddButton) {
    const refreshUserOptions = async () => {
        const response = await fetch(userAddButton.dataset.userOptionsUrl, {
            headers: { Accept: 'application/json' },
            cache: 'no-store',
        });
        if (!response.ok) {
            throw new Error(`Could not refresh user options (${response.status}).`);
        }

        const users = await response.json();
        document.querySelectorAll('select[data-user-select]').forEach((select) => {
            const selectedUserId = select.value;
            select.replaceChildren(new Option('Select User', ''));
            users.forEach((user) => select.add(new Option(user.name, String(user.id))));
            select.value = selectedUserId;
        });
    };

    window.addEventListener('focus', () => {
        if (document.visibilityState === 'visible') {
            refreshUserOptions().catch((error) => console.error(error));
        }
    });
}

quickCreateForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!activeQuickCreate) return;

    quickCreateError.hidden = true;
    quickCreateSave.disabled = true;
    quickCreateSave.textContent = 'Saving…';

    try {
        const response = await fetch(activeQuickCreate.config.storeUrl, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(quickCreateForm),
        });
        const data = await response.json();

        if (!response.ok) {
            const messages = Object.values(data.errors || {}).flat();
            throw new Error(messages.join(' ') || data.message || 'Could not save this record.');
        }

        const value = data.value ?? data.id ?? data.bom_number;
        const label = data.label ?? data.name ?? data.fg_name;
        if (value == null || typeof label !== 'string') {
            throw new Error('The saved record response was incomplete.');
        }

        const completed = activeQuickCreate;
        quickCreateDialog.close();
        activeQuickCreate = null;

        if (quickCreateStack.length) {
            restoreQuickCreateFrame(quickCreateStack.pop(), { value, label, uom: data.uom });
        } else if (completed.destination.type === 'external') {
            const select = completed.destination.select;
            const option = new Option(label, value, true, true);
            if (data.uom) option.dataset.uom = data.uom;
            select.add(option);
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    } catch (error) {
        quickCreateError.textContent = error.message || 'Could not save this record. Please try again.';
        quickCreateError.hidden = false;
    } finally {
        if (quickCreateDialog.open) {
            quickCreateSave.disabled = false;
            quickCreateSave.textContent = 'Save and Select';
        }
    }
});

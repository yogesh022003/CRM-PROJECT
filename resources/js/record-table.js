const pageSize = 25;

export function initializeRecordTable({ endpoint, fields, filters, action }) {
    const body = document.getElementById('loop');
    const panel = body.closest('.crm-table-panel');
    const footer = panel.querySelector('[data-table-footer]');
    const count = panel.querySelector('[data-table-count]');
    const previous = panel.querySelector('[data-table-previous]');
    const next = panel.querySelector('[data-table-next]');
    const inputs = Object.entries(filters).map(([id, field]) => [document.getElementById(id), field]);
    let records = [];
    let page = 0;

    function showMessage(message) {
        body.replaceChildren();
        const cell = body.insertRow().insertCell();
        cell.colSpan = fields.length + Number(Boolean(action));
        cell.className = 'crm-table-empty';
        cell.textContent = message;
        footer.hidden = true;
    }

    function render() {
        const rows = records.filter(record => inputs.every(([input, field]) =>
            String(record[field] ?? '').toLowerCase().includes(input.value.trim().toLowerCase())
        ));

        if (rows.length === 0) {
            showMessage('No matching records.');
            return;
        }

        body.replaceChildren();
        const start = page * pageSize;
        for (const record of rows.slice(start, start + pageSize)) {
            const row = body.insertRow();
            for (const field of fields) {
                const value = typeof field === 'function' ? field(record) : record[field];
                row.insertCell().textContent = value ?? '—';
            }
            if (action) {
                row.insertCell().append(createAction(action, record, panel.dataset.csrf));
            }
        }

        const end = Math.min(start + pageSize, rows.length);
        count.textContent = `${start + 1}–${end} of ${rows.length}`;
        footer.hidden = false;
        previous.disabled = page === 0;
        next.disabled = end === rows.length;
    }

    showMessage('Loading records…');
    fetch(endpoint, { headers: { Accept: 'application/json' } })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (!Array.isArray(data)) throw new Error('Unexpected response');
            records = data;
            for (const [input] of inputs) {
                input.addEventListener('input', () => {
                    page = 0;
                    render();
                });
                input.form?.addEventListener('submit', event => event.preventDefault());
            }
            previous.addEventListener('click', () => { page--; render(); });
            next.addEventListener('click', () => { page++; render(); });
            render();
        })
        .catch(() => showMessage('Could not load records. Refresh the page to try again.'));
}

export function recordPath(base, ...segments) {
    return `${base}/${segments.map(value => encodeURIComponent(String(value))).join('/')}`;
}

function createAction(action, record, csrf) {
    const form = document.createElement('form');
    form.className = 'crm-table-action';
    form.method = action.method ?? 'get';
    form.action = action.path(record);

    if (action.quantity) {
        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = csrf;
        const quantity = document.createElement('input');
        quantity.type = 'number';
        quantity.name = 'quantity';
        quantity.min = '1';
        quantity.required = true;
        quantity.className = 'range';
        quantity.setAttribute('aria-label', 'Quantity to add');
        form.append(token, quantity);
    }

    const button = document.createElement('button');
    button.type = 'submit';
    button.className = 'button';
    button.textContent = action.label;
    form.append(button);

    if (action.confirm) {
        form.addEventListener('submit', event => {
            if (!window.confirm(action.confirm)) event.preventDefault();
        });
    }

    return form;
}

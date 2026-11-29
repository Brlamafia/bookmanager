document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggle = document.querySelector('[data-sidebar-toggle]');

    const closeSidebar = () => {
        sidebar?.classList.remove('open');
        backdrop?.classList.remove('show');
    };

    toggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('open');
        backdrop?.classList.toggle('show');
    });

    backdrop?.addEventListener('click', closeSidebar);

    const normalizeSearch = (value) => value.toLowerCase().normalize('NFD').replace(/\p{M}/gu, '').trim();
    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const table = document.getElementById(input.dataset.tableSearch);
        const rows = Array.from(table.querySelectorAll('[data-search-row]'), (row) => ({
            row,
            text: normalizeSearch(Array.from(row.cells, (cell) => cell.textContent).join(' ')),
        }));
        const empty = table.querySelector('[data-search-empty]');
        input.addEventListener('input', () => {
            const term = normalizeSearch(input.value);
            let visible = 0;
            rows.forEach(({ row, text }) => {
                row.hidden = !text.includes(term);
                visible += Number(!row.hidden);
            });
            empty.hidden = visible > 0;
        });
    });

    document.querySelectorAll('.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});


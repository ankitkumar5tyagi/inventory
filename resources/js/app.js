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


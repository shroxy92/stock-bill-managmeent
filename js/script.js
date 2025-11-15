
function addRow(tableId) {
  const table = document.getElementById(tableId);
  const newRow = table.rows[1].cloneNode(true);
  table.tBodies[0].appendChild(newRow);
}

function removeRow(button) {
  const row = button.closest('tr');
  const table = row.closest('table');
  if (table.rows.length > 2) row.remove();
}

function showMenu(role) {
  const allMenus = document.querySelectorAll('[data-role]');
  allMenus.forEach(menu => {
    menu.style.display = menu.dataset.role.includes(role) ? 'block' : 'none';
  });
}

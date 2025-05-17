document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.querySelector('.sidebar');
  const navItems = document.querySelectorAll('.sidebar-nav li');
  const activeIndicator = document.querySelector('.active-indicator');

  if (!activeIndicator) {
    // If .active-indicator doesn't exist in HTML, create and append it
    const indicator = document.createElement('div');
    indicator.classList.add('active-indicator');
    sidebar.querySelector('.sidebar-nav').appendChild(indicator);
  }

  const indicatorEl = document.querySelector('.active-indicator');

  function updateActiveIndicator(el) {
    // Position the indicator to align with active menu item
    const sidebarRect = sidebar.getBoundingClientRect();
    const elRect = el.getBoundingClientRect();
    const offsetTop = elRect.top - sidebarRect.top;
    indicatorEl.style.top = `${offsetTop}px`;
  }

  // Set initial active item indicator position
  const activeItem = document.querySelector('.sidebar-nav li.active');
  if (activeItem) {
    updateActiveIndicator(activeItem);
  }

  // On clicking nav items, update active class and move indicator
  navItems.forEach(item => {
    item.addEventListener('click', () => {
      // Remove old active
      document.querySelector('.sidebar-nav li.active')?.classList.remove('active');
      // Add new active
      item.classList.add('active');
      // Move indicator
      updateActiveIndicator(item);
    });
  });

  // Optional: Search box filtering functionality
  const searchInput = document.querySelector('.search-box input[type="search"]');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const query = searchInput.value.toLowerCase();
      const tableRows = document.querySelectorAll('.patients-table tbody tr');
      tableRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
      });
    });
  }
});
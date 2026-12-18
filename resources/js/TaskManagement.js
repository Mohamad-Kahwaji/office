function toggleSidebar() {
      document.getElementById('app-sidebar').classList.toggle('translate-x-full');
      document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }
    function filterTasks(type, btn) {
      document.querySelectorAll('.type-btn').forEach(b => {
        b.classList.remove('bg-primary', 'text-on-primary');
        b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
      });
      btn.classList.add('bg-primary', 'text-on-primary');
      btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
      document.querySelectorAll('.task-card').forEach(c => {
        c.classList.toggle('hidden', type !== 'all' && c.dataset.type !== type);
      });
    }
    function openTaskDrawer(title, type, status) {
      document.getElementById('td-title').textContent = title;
      document.getElementById('td-type').textContent = type;
      document.getElementById('td-status').textContent = status;
      document.getElementById('task-drawer').classList.remove('hidden');
    }
    function closeTaskDrawer() { document.getElementById('task-drawer').classList.add('hidden'); }

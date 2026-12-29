function toggleSidebar() {
      const sidebar = document.getElementById('app-sidebar');
      const backdrop = document.getElementById('sidebar-backdrop');
      sidebar.classList.toggle('translate-x-full');
      backdrop.classList.toggle('hidden');
    }
    function toggleNotifications() {
      document.getElementById('notif-dropdown').classList.toggle('hidden');
    }
    function showModuleNotice(name) {
      const toast = document.getElementById('module-toast');
      document.getElementById('module-toast-text').textContent = 'وحدة "' + name + '" مهيأة للتوسع في المرحلة التالية ضمن نفس البنية الموحدة.';
      toast.classList.remove('hidden');
      setTimeout(() => toast.classList.add('hidden'), 3200);
    }

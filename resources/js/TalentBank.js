function toggleSidebar() {
      document.getElementById('app-sidebar').classList.toggle('translate-x-full');
      document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }
    function filterTalents() {
      const q = document.getElementById('talent-search').value.toLowerCase();
      const status = document.getElementById('status-filter').value;
      const dir = document.getElementById('directorate-filter').value;
      document.querySelectorAll('#talent-tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        const matchQ = !q || text.includes(q);
        const matchS = !status || row.dataset.status === status;
        const matchD = !dir || row.dataset.dir === dir;
        row.classList.toggle('hidden', !(matchQ && matchS && matchD));
      });
    }
    function openAddModal() { document.getElementById('add-modal').classList.remove('hidden'); }
    function closeAddModal() { document.getElementById('add-modal').classList.add('hidden'); }
    function openProfile(name, sub, status) {
      document.getElementById('profile-name').textContent = name;
      document.getElementById('profile-sub').textContent = sub;
      document.getElementById('profile-status').textContent = status;
      document.getElementById('profile-drawer').classList.remove('hidden');
    }
    function closeProfile() { document.getElementById('profile-drawer').classList.add('hidden'); }
    function toggleProfileEdit() { alert('تم تفعيل وضع التعديل على حقول ملف الكفاءة.'); }

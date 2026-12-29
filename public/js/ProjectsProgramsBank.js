function toggleSidebar() {
      document.getElementById('app-sidebar').classList.toggle('translate-x-full');
      document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }
    function switchTab(id, btn) {
      ['current', 'archive', 'programs'].forEach(t => {
        document.getElementById('tab-' + t).classList.toggle('hidden', t !== id);
        if (t === id) document.getElementById('tab-' + t).classList.add('flex');
      });
      document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('border-secondary', 'text-primary', 'bg-surface-container-lowest');
        b.classList.add('border-transparent', 'text-on-surface-variant');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('border-secondary', 'text-primary', 'bg-surface-container-lowest');
      btn.classList.remove('border-transparent', 'text-on-surface-variant');
      btn.setAttribute('aria-selected', 'true');
    }
    function filterDocs() {
      const q = document.getElementById('doc-search').value.toLowerCase();
      const c = document.getElementById('doc-cat').value;
      document.querySelectorAll('#doc-tbody tr').forEach(r => {
        const matchQ = !q || r.textContent.toLowerCase().includes(q);
        const matchC = !c || r.dataset.cat === c;
        r.classList.toggle('hidden', !(matchQ && matchC));
      });
    }
    function openProjectModal() { document.getElementById('project-modal').classList.remove('hidden'); }
    function closeProjectModal() { document.getElementById('project-modal').classList.add('hidden'); }
    function openProjectDetail(title) { alert('عرض تفاصيل المشروع الكاملة ومراحله لـ: ' + title); }

function toggleSidebar(){document.getElementById('app-sidebar').classList.toggle('translate-x-full');document.getElementById('sidebar-backdrop').classList.toggle('hidden');}

document.getElementById('talent-form').addEventListener('submit', e => {
  const f = e.target;
  if (!f.checkValidity()) { e.preventDefault(); f.reportValidity(); }
});

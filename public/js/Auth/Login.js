
    function togglePassword() {
      const input = document.getElementById('password');
      const icon = document.getElementById('eye-icon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
      } else {
        input.type = 'password';
        icon.textContent = 'visibility';
      }
    }
    function handleLogin(e) {
      e.preventDefault();
      const user = document.getElementById('username').value.trim();
      const pass = document.getElementById('password').value.trim();
      if (!user || !pass) {
        document.getElementById('login-error').classList.remove('hidden');
        return;
      }
      window.location.href = '../admin/Admin.html';
    }
    function showResetNote(e) {
      e.preventDefault();
      alert('يتم إرسال رابط استعادة كلمة المرور عبر البريد المؤسسي الموثق من خلال مسؤول النظام.');
    }
  
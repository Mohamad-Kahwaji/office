document.querySelector('form').addEventListener('submit',e=>{
  e.preventDefault();
  const f=e.target, ok=f.password.value===f.password_confirmation.value;
  document.getElementById('form-error').classList.toggle('hidden',ok);
  // اربط هون مع Laravel
});

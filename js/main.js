// js/main.js - small client-side validation and helpers
document.addEventListener('submit', function(e){
  const form = e.target;
  if (form.classList.contains('needs-validate')) {
    const required = form.querySelectorAll('[required]');
    let ok = true;
    required.forEach(function(el){
      if (!el.value || el.value.trim() === '') {
        ok = false;
        el.classList.add('invalid');
      } else {
        el.classList.remove('invalid');
      }
    });
    if (!ok) {
      e.preventDefault();
      alert('Please fill all required fields.');
    }
  }
});

// Simple confirmation helper for delete links/buttons
function confirmDelete(e, message='Are you sure?') {
  if (!confirm(message)) {
    e.preventDefault ? e.preventDefault() : null;
    return false;
  }
  return true;
}

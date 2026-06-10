(function () {
  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.edit-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetName = btn.dataset.target;
        const input = document.querySelector(`[name="${targetName}"]`);
        if (!input) return;
        input.disabled = false;
        input.focus();
        btn.style.display = 'none';
      });
    });
  });
})();

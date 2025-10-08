// Basic client-side behaviors
(function(){
  // Confirm deletions
  document.addEventListener('click', function(e){
    const el = e.target.closest('[data-confirm]');
    if (el) {
      if (!confirm(el.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    }
  });
  // Sidebar toggle (admin)
  document.addEventListener('DOMContentLoaded', function(){
    var btn = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('sidebar');
    if (btn && sidebar) {
      btn.addEventListener('click', function(){
        sidebar.classList.toggle('collapsed');
      });
    }
  });
})();

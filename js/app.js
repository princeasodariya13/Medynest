// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function () {
  const toggler = document.getElementById('sidebar-toggler');
  const sidebar = document.getElementById('app-sidebar');
  if (toggler && sidebar) {
    toggler.addEventListener('click', function () {
      sidebar.classList.toggle('open');
    });
  }

  // Auto-dismiss alerts after 4 seconds
  document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(function () { el.remove(); }, 500);
    }, 4000);
  });
});

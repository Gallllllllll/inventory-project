(function () {
    var root = document.documentElement;

    // Toggle tema (terang/gelap)
    var themeBtn = document.getElementById('themeToggle');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
        });
    }

    // Collapse sidebar (desktop)
    var sidebarBtn = document.getElementById('sidebarToggle');
    if (sidebarBtn) {
        sidebarBtn.addEventListener('click', function () {
            var collapsed = root.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'expanded');
        });
    }

    // Modal konfirmasi hapus: isi action & nama dari tombol pemicu
    var deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) return;

            deleteModal.querySelector('form').setAttribute('action', trigger.getAttribute('data-action'));
            deleteModal.querySelector('[data-delete-name]').textContent =
                trigger.getAttribute('data-name') || 'Data ini';
        });
    }
})();
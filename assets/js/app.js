// JS kustom. Tutup sidebar mobile setelah menu diklik.
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebarMenu');
    if (!sidebar) return;
    sidebar.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            var c = bootstrap.Collapse.getInstance(sidebar);
            if (c) c.hide();
        });
    });
});

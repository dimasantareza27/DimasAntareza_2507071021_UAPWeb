document.addEventListener('DOMContentLoaded', function () {
    const tombolHapus = document.querySelectorAll('.btn-hapus');
    tombolHapus.forEach(function (tombol) {
        tombol.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data peminjaman ini?')) {
                e.preventDefault();
            }
        });
    });

    const tombolTab = document.querySelectorAll('.tab-btn');
    const daftarPanel = document.querySelectorAll('.panel');
    if (tombolTab.length > 0 && daftarPanel.length > 0) {
        tombolTab.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-target');
                tombolTab.forEach(function (t) {
                    t.classList.remove('aktif');
                });
                daftarPanel.forEach(function (p) {
                    p.classList.remove('aktif');
                });
                btn.classList.add('aktif');
                const panelTarget = document.getElementById(targetId);
                if (panelTarget) {
                    panelTarget.classList.add('aktif');
                }
            });
        });
    }
});

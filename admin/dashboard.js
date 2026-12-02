document.addEventListener("DOMContentLoaded", function () {
    var tombolLogout = document.getElementById("btn-logout");

    if (tombolLogout) {
        tombolLogout.addEventListener("click", function (e) {
            if (!confirm("Yakin ingin keluar?")) {
                e.preventDefault();
            }
        });
    }

    var tombolHapusList = document.querySelectorAll(".admin-btn-hapus");

    tombolHapusList.forEach(function (tombolHapus) {
        tombolHapus.addEventListener("click", function (e) {
            var namaBarang = tombolHapus.getAttribute("data-nama") || "laporan ini";
            if (!confirm('Yakin ingin menghapus "' + namaBarang + '"?')) {
                e.preventDefault();
            }
        });
    });
});
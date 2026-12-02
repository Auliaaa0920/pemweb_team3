document.addEventListener("DOMContentLoaded", function () {
    var formEdit = document.getElementById("form-edit-barang");
    var inputMediaBaru = document.getElementById("mediaBaru");

    var maxFotoBytes = 5 * 1024 * 1024;
    var maxVideoBytes = 50 * 1024 * 1024;
    var ekstensiFoto = ["jpg", "jpeg", "png", "webp"];
    var ekstensiVideo = ["mp4", "webm"];

    if (inputMediaBaru) {
        inputMediaBaru.addEventListener("change", function () {
            var files = inputMediaBaru.files;
            if (!files || files.length === 0) {
                return;
            }

            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var parts = file.name.split(".");
                var ext = parts.length > 1 ? parts.pop().toLowerCase() : "";

                if (ekstensiFoto.indexOf(ext) !== -1 && file.size > maxFotoBytes) {
                    alert('File foto "' + file.name + '" melebihi batas maksimal 5 MB.');
                    inputMediaBaru.value = "";
                    return;
                }

                if (ekstensiVideo.indexOf(ext) !== -1 && file.size > maxVideoBytes) {
                    alert('File video "' + file.name + '" melebihi batas maksimal 50 MB.');
                    inputMediaBaru.value = "";
                    return;
                }
            }
        });
    }

    if (formEdit) {
        formEdit.addEventListener("submit", function (e) {
            var checkboxesHapus = formEdit.querySelectorAll('input[name="hapus_media[]"]:checked');
            if (checkboxesHapus.length > 0) {
                var yakin = confirm("Ada " + checkboxesHapus.length + " file media yang dicentang untuk dihapus. Lanjutkan simpan perubahan?");
                if (!yakin) {
                    e.preventDefault();
                }
            }
        });
    }
});
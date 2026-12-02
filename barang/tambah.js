document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form[action="proses-tambah.php"]');
    const picker = document.getElementById('mediaPicker');
    const btnTambah = document.getElementById('btnTambahFile');
    const inputFinal = document.getElementById('mediaFinal');
    const listEl = document.getElementById('daftarFileTerpilih');

    if (!form || !picker || !btnTambah || !inputFinal || !listEl) {
        return;
    }

    let antreanFile = new DataTransfer();

    function sinkronkanKeInputFinal() {
        inputFinal.files = antreanFile.files;
        renderDaftar();
    }

    function renderDaftar() {
        listEl.innerHTML = '';
        if (antreanFile.files.length === 0) {
            return;
        }

        Array.from(antreanFile.files).forEach((file, index) => {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center px-2 py-1';

            const info = document.createElement('span');
            const ukuranMB = (file.size / (1024 * 1024)).toFixed(2);
            info.textContent = `${index + 1}. ${file.name} (${ukuranMB} MB)`;

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.className = 'btn btn-sm btn-link text-danger text-decoration-none p-0';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', function () {
                const dtBaru = new DataTransfer();
                Array.from(antreanFile.files).forEach((f, idx) => {
                    if (idx !== index) dtBaru.items.add(f);
                });
                antreanFile = dtBaru;
                sinkronkanKeInputFinal();
            });

            li.appendChild(info);
            li.appendChild(btnHapus);
            listEl.appendChild(li);
        });
    }

    function masukkanFileDariPicker() {
        if (!picker.files || picker.files.length === 0) return;

        Array.from(picker.files).forEach(file => {
            const sudahAda = Array.from(antreanFile.files).some(
                f => f.name === file.name && f.size === file.size
            );
            if (!sudahAda) {
                antreanFile.items.add(file);
            }
        });

        picker.value = '';
        sinkronkanKeInputFinal();
    }

    picker.addEventListener('change', masukkanFileDariPicker);
    btnTambah.addEventListener('click', function () {
        picker.click();
    });

    form.addEventListener('submit', function (e) {
        if (antreanFile.files.length === 0) {
            e.preventDefault();
            alert('Silakan pilih minimal satu foto atau video barang.');
        }
    });
});
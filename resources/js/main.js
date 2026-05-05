document.addEventListener('DOMContentLoaded', function () {

    const modalNamaEl = document.getElementById('modalNama');
    if (!modalNamaEl) return;

    const namaInput = document.getElementById('namaInput');
    const inputNama = document.getElementById('inputNama');
    const namaError = document.getElementById('namaError');
    const btnMulaiKuis = document.getElementById('btnMulaiKuis');
    const btnKirim = document.getElementById('btnKirim');

    const modalNama = new bootstrap.Modal(modalNamaEl);
    modalNama.show();

    modalNamaEl.addEventListener('shown.bs.modal', function () {
        namaInput.focus();
    });

    btnMulaiKuis.addEventListener('click', function () {
        const nama = namaInput.value.trim();

        if (!nama) {
            namaError.style.display = 'block';
            namaInput.focus();
            return;
        }

        namaError.style.display = 'none';
        inputNama.value = nama;
        modalNama.hide();
    });

    namaInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            btnMulaiKuis.click();
        }
    });

    btnKirim.addEventListener('click', function () {
        if (!inputNama.value.trim()) {
            modalNama.show();
            return;
        }

        document.getElementById('formKuis').submit();
    });

});
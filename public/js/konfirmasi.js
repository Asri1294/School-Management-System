const dialog = document.getElementById('dialog-hapus');
const teksDialog = document.getElementById('dialog-teks');
let formMenunggu = null;

document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!form.dataset.konfirmasi) return;

    event.preventDefault();
    formMenunggu = form;
    teksDialog.textContent = form.dataset.konfirmasi;
    dialog.showModal();
});

document.getElementById('dialog-batal').addEventListener('click', function () {
    dialog.close();
});

document.getElementById('dialog-ya').addEventListener('click', function () {
    if (formMenunggu) formMenunggu.submit();
});

document.querySelectorAll('.pesan-sukses').forEach(function (pesan) {
    function tutup() {
        pesan.classList.add('hilang');
        setTimeout(function () { pesan.remove(); }, 400);
    }
    pesan.addEventListener('click', tutup);
    setTimeout(tutup, 7000);
});
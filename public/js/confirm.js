const dialog = document.getElementById('confirm-dialog');
const dialogText = document.getElementById('confirm-text');
let pendingForm = null;

document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!form.dataset.confirm) return;

    event.preventDefault();
    pendingForm = form;
    dialogText.textContent = form.dataset.confirm;
    dialog.showModal();
});

document.getElementById('confirm-cancel').addEventListener('click', function () {
    dialog.close();
});

document.getElementById('confirm-yes').addEventListener('click', function () {
    if (pendingForm) pendingForm.submit();
});

// Pesan sukses hilang saat diklik atau setelah 7 detik
document.querySelectorAll('.alert-success').forEach(function (message) {
    function dismiss() {
        message.classList.add('is-hidden');
        setTimeout(function () { message.remove(); }, 400);
    }
    message.addEventListener('click', dismiss);
    setTimeout(dismiss, 7000);
});
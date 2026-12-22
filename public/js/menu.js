const tombolMenu = document.getElementById('tombol-menu');
const layarSempit = window.matchMedia('(max-width: 768px)');

// Ingat pilihan di layar lebar
if (localStorage.getItem('menu') === 'tutup') {
    document.body.classList.add('menu-tutup');
}

tombolMenu.addEventListener('click', function () {
    if (layarSempit.matches) {
        document.body.classList.toggle('menu-buka');
    } else {
        const tertutup = document.body.classList.toggle('menu-tutup');
        localStorage.setItem('menu', tertutup ? 'tutup' : 'buka');
    }
});

// Di layar sempit: klik bagian gelap untuk menutup
document.body.addEventListener('click', function (event) {
    if (event.target === document.body) {
        document.body.classList.remove('menu-buka');
    }
});

// Tombol Esc juga menutup
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        document.body.classList.remove('menu-buka');
    }
});
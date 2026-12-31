const menuButton = document.getElementById('menu-button');
const narrowScreen = window.matchMedia('(max-width: 768px)');

menuButton.addEventListener('click', function () {
    if (narrowScreen.matches) {
        document.body.classList.toggle('menu-open');
    } else {
        const isClosed = document.body.classList.toggle('menu-closed');
        localStorage.setItem('menu', isClosed ? 'closed' : 'open');
    }
});

// Di layar sempit: klik bagian gelap untuk menutup
document.body.addEventListener('click', function (event) {
    if (event.target === document.body) {
        document.body.classList.remove('menu-open');
    }
});

// Tombol Esc juga menutup
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        document.body.classList.remove('menu-open');
    }
});
const awal = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>';
const mata = awal + '</svg>';
const mataCoret = awal + '<path d="M3 3l18 18"/></svg>';

document.querySelectorAll('input[type="password"]').forEach(function (kotak) {
    const bungkus = document.createElement('div');
    bungkus.style.position = 'relative';
    kotak.parentNode.insertBefore(bungkus, kotak);
    bungkus.appendChild(kotak);

    kotak.style.width = '100%';
    kotak.style.boxSizing = 'border-box';
    kotak.style.paddingRight = '44px';
    const gaya = window.getComputedStyle(kotak);
    ['height', 'padding', 'border', 'borderRadius', 'fontSize', 'fontFamily', 'backgroundColor', 'color', 'margin'].forEach(function (nama) {
        kotak.style[nama] = gaya[nama];
    });

    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.innerHTML = mata;
    tombol.title = 'Lihat sandi';
    tombol.style.cssText = 'position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; color:#6b7280; cursor:pointer; display:flex;';

    tombol.addEventListener('click', function () {
        const tersembunyi = kotak.type === 'password';

        kotak.type = tersembunyi ? 'text' : 'password';
        tombol.innerHTML = tersembunyi ? mataCoret : mata;
        tombol.title = tersembunyi ? 'Sembunyikan sandi' : 'Lihat sandi';
    });

    bungkus.appendChild(tombol);
});
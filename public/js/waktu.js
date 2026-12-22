function tampilkanWaktu() {
    const sekarang = new Date();
    const tanggal = sekarang.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    });
    const jam = sekarang.toLocaleTimeString('id-ID');

    document.getElementById('waktu').textContent = tanggal + ' · ' + jam;
}

tampilkanWaktu();
setInterval(tampilkanWaktu, 1000);
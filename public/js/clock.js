function showClock() {
    const now = new Date();
    const date = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    });
    const time = now.toLocaleTimeString('id-ID');

    document.getElementById('clock').textContent = date + ' · ' + time;
}

showClock();
setInterval(showClock, 1000);
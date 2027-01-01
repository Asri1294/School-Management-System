// Cari langsung saat mengetik di halaman daftar
const searchInput = document.querySelector('.filter-bar input[name="search"]');

if (searchInput) {
    const form = searchInput.form;
    let timer = null;
    let controller = null;

    async function liveSearch() {
        // Susun alamat dari isi kotak cari dan semua filter
        const query = new URLSearchParams(new FormData(form));
        const url = form.action + '?' + query.toString();

        // Batalkan permintaan lama yang belum selesai
        if (controller) controller.abort();
        controller = new AbortController();

        try {
            const response = await fetch(url, { signal: controller.signal });
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const newTable = page.querySelector('.table-wrapper');

            // Bila tabel tidak ada (misalnya sesi habis), buka halamannya biasa
            if (!newTable) {
                window.location.href = url;
                return;
            }

            document.querySelector('.table-wrapper').innerHTML = newTable.innerHTML;
            document.querySelector('.total-count').textContent = page.querySelector('.total-count').textContent;
            const exportLink = document.querySelector('.button-export');
            if (exportLink) exportLink.href = page.querySelector('.button-export').href;
            history.replaceState(null, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') console.error(error);
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(liveSearch, 300);
    });
}
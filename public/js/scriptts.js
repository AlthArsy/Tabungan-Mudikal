// Tampilkan / sembunyikan password (dipanggil dari onclick="showHide()")
function showHide() {
    const pw = document.getElementById('password');
    pw.type = pw.type === 'password' ? 'text' : 'password';
}

// Dropdown pencarian NIS. Hanya aktif di halaman yang punya #nis, #id_siswa dan #nisDropdown.
(function () {
    const nisInput = document.getElementById('nis');
    const idSiswaInput = document.getElementById('id_siswa');
    const dropdown = document.getElementById('nisDropdown');
    if (!nisInput || !idSiswaInput || !dropdown) return;

    let debounceTimer;

    nisInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const keyword = this.value.trim();
        idSiswaInput.value = '';

        if (keyword.length < 1) {
            dropdown.innerHTML = '';
            dropdown.style.display = 'none';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/aktivasi/cari-nis?q=${encodeURIComponent(keyword)}`)
                .then(res => res.json())
                .then(renderDropdown)
                .catch(() => { dropdown.style.display = 'none'; });
        }, 300);
    });

    function renderDropdown(items) {
        if (!items.length) {
            dropdown.innerHTML = '';
            dropdown.style.display = 'none';
            return;
        }
        dropdown.innerHTML = items.map(item =>
            `<div class="nis-dropdown-item" data-id="${item.id_siswa}" data-nis="${item.nis}">
                <strong>${item.nis}</strong> — ${item.nama}
            </div>`
        ).join('');
        dropdown.style.display = 'block';
    }

    dropdown.addEventListener('click', function (e) {
        const item = e.target.closest('.nis-dropdown-item');
        if (!item) return;
        nisInput.value = item.dataset.nis;
        idSiswaInput.value = item.dataset.id;
        dropdown.style.display = 'none';
    });

    document.addEventListener('click', function (e) {
        if (!nisInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
})();

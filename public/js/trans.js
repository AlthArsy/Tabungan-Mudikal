(function () {
    const nisInput = document.getElementById('nis');
    const idRekeningInput = document.getElementById('id_rekening');
    const dropdown = document.getElementById('nisDropdown');
    let debounceTimer;

    nisInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const keyword = this.value.trim();
        idRekeningInput.value = '';
        idRekeningInput.dataset.saldo = 0;
        idRekeningInput.dispatchEvent(new Event('change'));

        if (keyword.length < 1) {
            dropdown.innerHTML = '';
            dropdown.style.display = 'none';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/transaksi/input/cari-nis?q=${encodeURIComponent(keyword)}`)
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
            `<div class="nis-dropdown-item" data-id="${item.id_rekening}" data-nis="${item.nis}" data-nama="${item.nama}" data-saldo="${item.saldo}">
                <strong>${item.nis}</strong> — ${item.nama} (Saldo: Rp ${Number(item.saldo).toLocaleString('id-ID')})
            </div>`
        ).join('');
        dropdown.style.display = 'block';
    }
    dropdown.addEventListener('click', function (e) {
        const item = e.target.closest('.nis-dropdown-item');
        if (!item) return;
        const saldoFormatted = Number(item.dataset.saldo).toLocaleString('id-ID');
        nisInput.value = `${item.dataset.nis} - ${item.dataset.nama} (Rp ${saldoFormatted})`;
        idRekeningInput.value = item.dataset.id;
        idRekeningInput.dataset.saldo = item.dataset.saldo;
        idRekeningInput.dispatchEvent(new Event('change'));
        dropdown.style.display = 'none';
    });

    document.addEventListener('click', function (e) {
        if (!nisInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
})();

document.addEventListener('DOMContentLoaded', function () {
    const rekeningInput = document.getElementById('id_rekening');
    const jenisSelect = document.getElementById('jenis_transaksi');
    if (!rekeningInput || !jenisSelect) return;
    const tarikOption = jenisSelect.querySelector('option[value="tarik"]');

    function updateTarikState() {
        const saldo = Number(rekeningInput.dataset.saldo || 0);
        tarikOption.disabled = saldo <= 0;
        if (saldo <= 0 && jenisSelect.value === 'tarik') {
            jenisSelect.value = 'setor';
        }
    }

    rekeningInput.addEventListener('change', updateTarikState);
    updateTarikState();
});
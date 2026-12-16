// Minimal Login Form
(function () {
    const nisInput = document.getElementById('nis');
    const idSiswaInput = document.getElementById('id_siswa');
    const dropdown = document.getElementById('nisDropdown');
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

class MinimalLoginForm extends FormUtils.LoginFormBase {
    constructor() {
        super({
            validators: {
                email: FormUtils.validateEmail,
                password: (value) => {
                    if (!value) return { isValid: false, message: 'Password is required' };
                    if (value.length < 6) return { isValid: false, message: 'Password must be at least 6 characters' };
                    return { isValid: true };
                },
            },
        });
    }
}

function showHide() {
    var pw = document.getElementById("password");
    pw.type = pw.type === "password" ? "text" : "password";
}

document.addEventListener('DOMContentLoaded', () => new MinimalLoginForm());



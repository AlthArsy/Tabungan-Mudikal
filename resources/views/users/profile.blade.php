@extends('dashboard')
@section('title', 'Edit Profile')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/css/home.css" />
@section('profil')
<style>
div.ep-alpa {
    margin-top: 30px;
    margin-left: 20px;
}
.ep-page-title {
    font-weight: 600;
    color: #000;
    margin: 0 0 24px;
    font-size: 34px;
}
.ep-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0px 10px 15px rgba(20,30,50,0.08);
    max-width: 602px;
    margin-left: 24%;
}
.ep-fields {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 32px;
}
.ep-field-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #444a5b;
    margin-bottom: 8px;
}
.ep-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    border: 1px solid #d1d6e0;
    border-radius: 10px;
    padding: 12px 16px;
}
.ep-input-wrapper input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 16px;
    color: #1d1b20;
    background: transparent;
}
.ep-toggle-eye {
    background: none;
    border: none;
    cursor: pointer;
    color: #8a92a6;
    font-size: 16px;
    padding: 0 0 0 8px;
}
.ep-submit-btn {
    width: 100%;
    background: #005eb5;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    padding: 14px;
    cursor: pointer;
    box-shadow: 0px 4px 6px rgba(0,94,181,0.18);
}
.ep-submit-btn:hover {
    background: #004a91;
}
.ep-error-message {
    color: #dc2626;
    font-size: 12px;
    margin-top: 4px;
    display: block;
}
@media (max-width: 768px) {

    div.ep-alpa {
        margin-top: 20px;
        margin-left: 0;
        padding: 0 16px;
    }

    .ep-page-title {
        font-size: 26px;
        margin-bottom: 20px;
    }

    .ep-card {
        width: 100%;
        max-width: none;
        box-sizing: border-box;
        margin-left: 0;
        padding: 24px 20px;
        border-radius: 16px;
        box-shadow: 0 6px 14px rgba(20, 30, 50, 0.08);
    }

    .ep-fields {
        gap: 18px;
        margin-bottom: 26px;
    }

    .ep-field-label {
        font-size: 13px;
        margin-bottom: 7px;
    }

    .ep-input-wrapper {
        min-height: 48px;
        box-sizing: border-box;
        padding: 10px 14px;
        border-radius: 9px;
    }

    .ep-input-wrapper input {
        min-width: 0;
        font-size: 15px;
    }

    .ep-toggle-eye {
        font-size: 15px;
        padding-left: 8px;
    }

    .ep-submit-btn {
        min-height: 48px;
        font-size: 15px;
        border-radius: 9px;
        padding: 13px;
    }

    .ep-error-message {
        font-size: 12px;
    }
}

@media (max-width: 480px) {

    div.ep-alpa {
        margin-top: 16px;
        padding: 0 12px;
    }

    .ep-page-title {
        font-size: 23px;
        margin-bottom: 16px;
    }

    .ep-card {
        padding: 20px 16px;
        border-radius: 14px;
    }

    .ep-fields {
        gap: 16px;
        margin-bottom: 22px;
    }

    .ep-input-wrapper {
        min-height: 46px;
        padding: 9px 12px;
    }

    .ep-input-wrapper input {
        font-size: 14px;
    }

    .ep-submit-btn {
        min-height: 46px;
        font-size: 14px;
    }
}
</style>
<div class="ep-alpa">
    <h1 class="ep-page-title">Edit Profile</h1>
    @if (Auth::guard('admin')->check())
        <div class="ep-card">
            <form method="POST" action="{{ route('admin.profil.update') }}">
                @csrf
                @method('PUT')

                <div class="ep-fields">

                    <div>
                        <label for="username" class="ep-field-label">Username</label>
                        <div class="ep-input-wrapper">
                            <input type="text" id="username" name="username" value="{{ old('username', $admin->username ?? '') }}" required>
                        </div>
                        @error('username')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_baru" class="ep-field-label">Password Baru</label>
                        <div class="ep-input-wrapper">
                            <input type="password" id="password_baru" name="password" placeholder="Kosongkan jika tidak diubah">
                            <button type="button" class="ep-toggle-eye" onclick="epTogglePassword('password_baru', this)">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="ep-field-label">Konfirmasi Password Baru</label>
                        <div class="ep-input-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                            <button type="button" class="ep-toggle-eye" onclick="epTogglePassword('password_confirmation', this)">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="ep-submit-btn">Simpan Perubahan</button>
            </form>
        </div>
    @elseif (Auth::guard('petugas')->check())
        <div class="ep-card">
            <form method="POST" action="{{ route('petugas.profil.update') }}">
                @csrf
                @method('PUT')

                <div class="ep-fields">

                    <div>
                        <label for="nis" class="ep-field-label">Nis (Read Only)</label>
                        <div class="ep-input-wrapper">
                            <input type="text" id="nis" name="nis" value="{{ old('nis', $petugas->nis ?? '') }}" readonly>
                        </div>
                        @error('nis')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror

                    <div>
                        <label for="nama" class="ep-field-label">Nama</label>
                        <div class="ep-input-wrapper">
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $petugas->nama ?? '') }}" required>
                        </div>
                        @error('nama')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_baru" class="ep-field-label">Password Baru</label>
                        <div class="ep-input-wrapper">
                            <input type="password" id="password_baru" name="password" placeholder="Kosongkan jika tidak diubah">
                            <button type="button" class="ep-toggle-eye" onclick="epTogglePassword('password_baru', this)">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="ep-field-label">Konfirmasi Password Baru</label>
                        <div class="ep-input-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                            <button type="button" class="ep-toggle-eye" onclick="epTogglePassword('password_confirmation', this)">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="ep-submit-btn">Simpan Perubahan</button>
            </form>
        </div>

    @elseif (Auth::guard('nasabah')->check())
        <div class="ep-card">
            <form method="POST" action="{{ route('nasabah.profil.update') }}">
                @csrf
                @method('PUT')

                <div class="ep-fields">

                    <div>
                        <label for="username" class="ep-field-label">Username</label>
                        <div class="ep-input-wrapper">
                            <input type="text" id="username" name="username" value="{{ old('username', $nasabah->username ?? '') }}">
                        </div>
                        @error('username')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="ep-field-label">Email</label>
                        <div class="ep-input-wrapper">
                            <input type="email" id="email" name="email" value="{{ old('email', $nasabah->email ?? '') }}" required>
                        </div>
                        @error('email')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_baru" class="ep-field-label">Password Baru</label>
                        <div class="ep-input-wrapper">
                            <input type="password" id="password_baru" name="password" placeholder="Kosongkan jika tidak diubah">
                            <button type="button" class="ep-toggle-eye" onclick="epTogglePassword('password_baru', this)">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="ep-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="ep-field-label">Konfirmasi Password Baru</label>
                        <div class="ep-input-wrapper">
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                            <button type="button" class="ep-toggle-eye" onclick="epTogglePassword('password_confirmation', this)">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                </div>


                <button type="submit" class="ep-submit-btn">Simpan Perubahan</button>
            </form>
        </div>

    @endif
</div>

<script>
function epTogglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    }
}
</script>
<script src="/js/data.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection


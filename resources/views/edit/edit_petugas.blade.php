@extends('dashboard')

@section('title', 'input Petugas')
@section('input')
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="icon" type="image/x-icon" href="/img/iconlogo.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/css/home.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/input.css">
<style>
p.error-messages {
    font-size: 12px;
    color: #000000;
    margin-top: 5px;
    padding-left: 5px;
}
</style>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Edit Petugas</h2>
            </div>
            
            <form class="login-form" id="loginForm" method="POST" action="{{ route('update.petugas', ['id_user_petugas' => $petugas->id_user_petugas])}}">
                @csrf
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="nis" name="nis" value="{{ old('nis', $petugas->nis ?? '') }}" maxlength="10">
                        <label for="nis">Nis</label>
                    </div>
                    <span class="error-message" id="nisError"></span>
                    @error('nis')
                        <p style="color:red;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $petugas->nama ?? '') }}" >
                        <label for="nama">Nama</label>
                    </div>
                    <span class="error-message" id="namaError"></span>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" >
                        <label for="password">Password</label>
                        <p style="display: flex; align-items: center; gap: 7px; margin-top: 8px; font-size: 13px; color: #555; cursor: pointer;">
                        <input type="checkbox" onclick="showHide()" style="width: 15px; height: 15px; accent-color: #3730a3; cursor: pointer;">
                        Tampilkan Password
                        </p>
                        <p class="error-messages">Password minimal 8 karakter</p>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>
            <a href="" class="login-btn">
                <span class="btn-text">Kembali</span>
            </a>
                <button type="submit" class="login-btn">
                    <span class="btn-text">Edit</span>
                </button>
            </form>
        </div>
    </div>

    <script src="/js/form-utils.js"></script>
    {{-- <script src="/js/script.js"></script> --}}
    <script>
        function showHide() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
    <script src="/js/form-utils.js"></script>
    <script src="/js/data.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection

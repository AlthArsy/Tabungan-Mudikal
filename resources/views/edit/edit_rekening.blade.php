@extends('dashboard')

@section('title', 'Input Rekening')

    {{-- <link rel="stylesheet" href="/css/insiswa.css">
    <link rel="stylesheet" href="/css/utama.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/home.css" />                   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="/css/input.css">


@section('input')
<style>
  
</style>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Edit Rekening</h2>
            </div>

            <form class="login-form" id="loginForm" method="POST" action="{{ route('update.rek', ['id_rekening' => $rekening->id_rekening]) }}">
                @csrf
                {{-- <div class="form-group">
                    <div class="input-wrapper">
                        <select id="id_siswa" name="id_siswa" required>
                            <option value="" disabled selected>pilih siswa</option>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id_siswa }}">{{ $s->nama}}</option>
                            @endforeach
                        </select>  
                    </div>
                    <span class="error-message" id="namaError"></span>
                </div> --}}
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" value="{{ old('username', $rekening->username ?? '') }}"  >
                        <label for="username">Username</label>
                    </div>
                    <span class="error-message" id="usernameError"></span>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" value="{{ old('email', $rekening->email ?? '') }}" >
                        <label for="email">Email</label>
                    </div>
                    <span class="error-message" id="emailError"></span>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="date" id="tahun_daftar" name="tahun_daftar" value="{{ old('tahun_daftar', $rekening->tahun_daftar ?? '') }}">
                        <label for="tahun_daftar">Tahun Daftar</label>
                    </div>
                    <span class="error-message" id="tahundaftarError"></span>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password">
                        <label for="password">Password</label>
                    </div>
                        <p style="display: flex; align-items: center; gap: 7px; margin-top: 8px; font-size: 13px; color: #555; cursor: pointer;">
                        <input type="checkbox" onclick="showHide()" style="width: 15px; height: 15px; accent-color: #3730a3; cursor: pointer;">
                        Tampilkan Password
                        </p>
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
<script>
// $(document).ready(function() {
//     $('#id_siswa').select2({
//         placeholder: 'pilih siswa',
//         width: '100%'
//     });
// });
function showHide() {
    var passwordInput = document.getElementById("password");
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}
</script>
{{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
    <script src="/js/form-utils.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/data.js"></script>
@endsection
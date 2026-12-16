@extends('dashboard')

@section('title', 'Input Siswa')

{{-- <link rel="stylesheet" href="/css/insiswa.css">
    <link rel="stylesheet" href="/css/utama.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/input.css">
@section('input')
<style>
  
</style>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Input Siswa Page</h2>
            </div>
            
            <form class="login-form" id="loginForm" method="POST" action="{{ route('siswa.push')}}">
                @csrf
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="nama" name="nama" required autocomplete="nama">
                        <label for="nama">Nama</label>
                    </div>
                    <span class="error-message" id="namaError"></span>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="nis" name="nis" required autocomplete="nis" maxlength="18">
                        <label for="nis">NIS</label>
                    </div>
                    <span class="error-message" id="nisError"></span>
                </div>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <!-- <input type="text" id="jurusan" name="jurusan" required autocomplete="jurusan"> -->
                            <select id="jurusan" name="jurusan" required>
                                <option value="">Jurusan</option>
                                <option value="RPL">RPL</option>
                                <option value="TITL">TITL</option>
                                <option value="TKR">TKR</option>
                                <option value="TBO">TBO</option>
                                <option value="TP">TP</option>
                                <option value="TSM">TSM</option>
                            </select>
                            
                        </div>
                    </div>
                <a href="" class="login-btn">
                    <span class="btn-text">Kembali</span>
                </a>
                <button type="submit" class="login-btn">
                    <span class="btn-text">Buat</span>
                </button>
            </form>
                    </div>
    </div>
    <script src="/js/form-utils.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/data.js"></script>
@endsection


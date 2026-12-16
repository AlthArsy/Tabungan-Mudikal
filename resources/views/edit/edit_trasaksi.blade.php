@extends('dashboard')

@section('title', 'input Transaksi')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/home.css" />
  <link rel="stylesheet" href="/css/input.css">
@section('input')
<style>
  
</style>
        <link rel="stylesheet" href="/css/insiswa.css">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Edit Trasaksi</h2>
            </div>
            
            <form class="login-form" id="loginForm" method="POST" action="{{ route('update.trasaksi', ['id_trasaksi'=> $transaksi->id_transaksi]) }}">
                @csrf
                <div class="form-group">
                        <label for="id_user_petugas" style="color: #525252; font-size: 14px; margin-left: 5px; margin-bottom: 5px;">Petugas</label>
                    <div class="input-wrapper">
                        <input type="text" id="id_admin" name="id_admin" value="{{Auth::guard('admin')->user()->username ?? '-'}}" readonly>
                    </div>
                    <span class="error-message" id="adminError"></span>
                </div>
                <div class="form-group">
                        <label for="id_user_petugas" style="color: #525252; font-size: 14px; margin-left: 5px; margin-bottom: 5px;">Petugas</label>
                    <div class="input-wrapper">
                        <input type="text" id="id_user_petugas" name="id_user_petugas" value="{{old('nama', $transaksi->petugas->nama ?? '')}}" readonly>
                    </div>
                    <span class="error-message" id="petugasError"></span>
                </div>
                <div class="form-group">
                        <label for="id_rekening" style="color: #525252; font-size: 14px; margin-left: 5px; margin-bottom: 5px;">Rekening Siswa</label>
                    {{-- <div class="input-wrapper">
                        <select id="id_rekening" name="id_rekening" required>
                            <option value="" disabled selected>pilih rekening</option>
                            @foreach($rekening as $r)
                               <option value="{{ $r->id_rekening }}" data-saldo="{{ $r->saldo }}">
                    {{ $r->siswa->nama }} (Saldo: Rp {{ number_format($r->saldo) }})
                </option>
                            @endforeach
                        </select>
                    </div> --}}
                    <div class="input-wrapper" style="position: relative;">
                        <input type="text" id="nis" name="nis" required autocomplete="off" placeholder="Nis"     value="{{ old('nis', ($transaksi->rekening->siswa->nis ?? '') . ' - ' . ($transaksi->rekening->siswa->nama ?? ''))}}" readonly>
                        <input type="hidden" id="id_rekening" name="id_rekening">
                        <div id="nisDropdown" class="nis-dropdown"></div>
                    </div>
                    <span class="error-message" id="id_rekeningError"></span>
                </div>
            
                <div class="form-group">
                        <label for="jenis_transaksi" style="color: #525252; font-size: 14px; margin-left: 5px; margin-bottom: 5px;">Jenis Transaksi</label>
                <div class="input-wrapper">
                    <select id="jenis_transaksi" name="jenis_transaksi" required>
                        <option value="setor"
                            {{ old('jenis_transaksi', $transaksi->jenis_transaksi) == 'setor' ? 'selected' : '' }}>
                            Setor
                        </option>
                    
                        <option value="tarik"
                            {{ old('jenis_transaksi', $transaksi->jenis_transaksi) == 'tarik' ? 'selected' : '' }}>
                            Tarik
                        </option>
                    </select>
                </div>
                <span class="error-message" id="jenisTransaksiError"></span>
                </div>
                <div class="form-group">
                    <label for="nominal" style="color: #525252; font-size: 14px; margin-left: 5px; margin-bottom: 5px;">Nominal</label>
                    <div class="input-wrapper">
                        <input type="number" id="nominal" name="nominal" placeholder="Masukkan nominal" required value="{{ old('nominal', $transaksi->nominal ?? '')}}">
                    </div>
                    <span class="error-message" id="nominalError"></span>
                </div>
                <div class="form-group">
                    <label for="tanggal_transaksi" style="color: #525252; font-size: 14px; margin-left: 5px; margin-bottom: 5px;">Nominal</label>
                    <div class="input-wrapper">
                        <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" value="{{old('tanggal_transaksi', $transaksi->tanggal_transaksi ?? '')}}" required>
                    </div>
                    <span class="error-message" id="nominalError"></span>
                </div>
            <a href="{{ route('data.data_transaksi') }}" class="login-btn">
                <span class="btn-text">Kembali</span>
            </a>
                <button type="submit" class="login-btn">
                    <span class="btn-text">Edit</span>
                </button>
            </form>
        </div>
    </div>
    {{-- <script src="/js/form-utils.js"></script>
    <script src="/js/trans.js"></script>    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/data.js"></script> --}}
@endsection


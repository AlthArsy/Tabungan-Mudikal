<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Detail Transaksi</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="/css/detail-transaksi.css" />
</head>
<style>
  
</style>
<body>
  <div class="body-bg">
    <div class="transaction-container">

      <!-- Header -->
      <div class="header">
        <p class="header__title">Detail Transaksi</p>
      </div>
      <!-- Status -->
      <div class="status-section">
        <div class="status-icon" style="border: 2px solid #000000;">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" >
            <path d="M5 13l4 4L19 7" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <p class="status-label">Berhasil</p>
        <p class="status-date">{{ $transaksi->created_at }}</p>
        <p class="status-amount">Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</p>
      </div>

      <!-- Detail Card -->
      <div class="detail-card">
        <div class="row">
          <p class="row__label">Nama Siswa</p>
          <p class="row__value">{{ $transaksi->rekening->siswa->nama ?? '-' }}</p>
        </div>
        <div class="row">
          <p class="row__label">ID / NIS</p>
          <p class="row__value">{{ $transaksi->rekening->siswa->nis ?? '-' }}</p>
        </div>
        <div class="row">
          <p class="row__label">Kode Transaksi</p>
          <p class="row__value">{{ $transaksi->kode_transaksi ?? '-' }}</p>
        </div>
        <div class="row">
          <p class="row__label">Keterangan</p>
          <p class="row__value">{{ $transaksi->jenis_transaksi ?? '-' }}</p>
        </div>
      </div>

      <!-- Summary Card -->
      <div class="summary-card">
        <div class="row row--muted">
          <p class="row__label">Total</p>
          <p class="row__value-muted">Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</p>
        </div>
        <div class="divider"></div>
        <div class="row">
          <p class="row__label row__label--lg">Total Saldo</p>
          <p class="row__value-accent">Rp {{ number_format($transaksi->rekening->saldo, 0, ',', '.') }}</p>
        </div>
      </div>

      <!-- Action Button -->
      <div class="action-buttons-container">
        @if (Auth::guard('admin')->check() || Auth::guard('petugas')->check())
          <a href="{{ route('data.data_transaksi') }}" class="action-buttons">
            <button type="button" class="btn-primary">Kembali</button>
          </a>
        @elseif (Auth::guard('nasabah')->check())
          <a href="{{ route('nasabah.riwayat') }}" class="action-buttons">
            <button type="button" class="btn-primary">Kembali</button>
          </a>
        @endif

          <a href="javascript:window.print()" class="action-buttons">
            <button type="button" class="btn-primary">Cetak Bukti</button>
          </a>
      </div>
    </div>
  </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Detail Transaksi</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('css/detail-transaksi.css') }}?v=2" />
</head>
<body>
@php $staf = Auth::guard('admin')->check() || Auth::guard('petugas')->check(); @endphp
<div class="app">
  <aside class="sidebar">
    <h1>Detail Transaksi</h1>

    @if ($staf)
      <section class="group">
        <h2>Printer struk</h2>
        <p class="status" id="printerStatus" role="status">Belum terhubung. Cetak Bukti akan membuka dialog cetak browser.</p>
        <button type="button" class="btn" id="btnBle">Hubungkan Bluetooth</button>
        <button type="button" class="btn" id="btnSerial">Hubungkan USB</button>
      </section>
      <section class="group">
        <h2><label for="selCols">Ukuran kertas</label></h2>
        <select class="btn" id="selCols">
          <option value="24">48 mm</option>
          <option value="32" selected>58 mm</option>
          <option value="42">72 mm</option>
          <option value="48">80 mm</option>
        </select>
      </section>
    @endif

    <nav class="group group--bawah">
      <button type="button" class="btn btn--primary" id="btnCetak">Cetak Bukti</button>
      <a class="btn btn--tengah" href="{{ $staf ? route('data.data_transaksi') : route('nasabah.riwayat') }}">Kembali</a>
    </nav>
  </aside>

  <main class="content">
    <section class="detail">
      <div class="detail__atas">
        <div class="cek">✓</div>
        <p class="detail__label">Berhasil</p>
        <p class="detail__jumlah">Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</p>
        <p class="detail__tanggal">{{ $transaksi->created_at->format('d-m-Y H:i') }}</p>
      </div>
      <dl>
        <div><dt>Nama Siswa</dt><dd>{{ $transaksi->rekening->siswa->nama ?? '-' }}</dd></div>
        <div><dt>ID / NIS</dt><dd>{{ $transaksi->rekening->siswa->nis ?? '-' }}</dd></div>
        <div><dt>Kode Transaksi</dt><dd>{{ $transaksi->kode_transaksi ?? '-' }}</dd></div>
        <div><dt>Keterangan</dt><dd>{{ ucfirst($transaksi->jenis_transaksi ?? '-') }}</dd></div>
        <div class="saldo"><dt>Total Saldo</dt><dd>Rp {{ number_format($transaksi->rekening->saldo, 0, ',', '.') }}</dd></div>
      </dl>
    </section>

    <div class="paper"><div id="struk"></div></div>
  </main>
</div>
<script src="{{ asset('js/thermal_print.js') }}?v=2"></script>
<script>
  ThermalPrint.init({
    data: @json($struk),
    dataUrl: @json($staf ? route('riwayat.print.data', $transaksi->kode_transaksi) : null),
  });
</script>
</body>
</html>

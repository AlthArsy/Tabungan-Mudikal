@extends('dashboard')

@section('title', 'Riwayat Transaksi')
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="/css/views.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
@section('datatra')
<style>
  
</style>
                    <div class="containers-fluid px-4">
                        <h1 class="mt-4">Riwayat Transaksi</h1>
                        <ol class="breadcrumb mb-4">
                            <a href="index.html">Dashboard</a>
                            Riwayat Transaksi
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable Trasaksi
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Rekening</th>
                                            <th>Jenis Transaksi</th>
                                            <th>Nominal</th>
                                            <th>Tanggal</th>
                                            <th>Dibuat Pada</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Rekening</th>
                                            <th>Jenis Transaksi</th>
                                            <th>Nominal</th>
                                            <th>Tanggal</th>
                                            <th>Dibuat Pada</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @forelse($transaksi as $t)
                                            <tr>
                                                <td>{{ $t->rekening->siswa->nama ?? '-' }}</td>
                                                <td>{{ $t->rekening->id_rekening ?? '-' }}</td>
                                                <td>{{ $t->jenis_transaksi }}</td>
                                                <td>Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                                                <td>{{ $t->tanggal_transaksi }}</td>
                                                <td>{{ $t->created_at}}</td>
                                                <td><a href="{{ route('riwayat.print', $t->kode_transaksi) }}" class="btn btn-sm btn-primary">Lihat</a></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">Belum ada data</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    {{-- <script src="/js/scripts.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="/js/datatables.js"></script>
    <script src="js/data.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection



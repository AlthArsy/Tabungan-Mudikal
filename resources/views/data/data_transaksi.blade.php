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
                        @if (Auth::guard('admin')->check() || Auth::guard('petugas')->check())
                        <a href="{{ route('input.input_transaksi') }}"  class="zee">Tambah Transaksi</a>
                        <br>
                        <br>
                        @if(session('success'))
                            <p style="color: green">{{ session('success') }}</p>
                        @endif
                        @endif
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
                                            <th>Penanggung</th>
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
                                            <th>Penanggung</th>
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
                                                <td>{{ $t->penanggung }}</td>
                                                <td>
                                                    <a href="{{ route('riwayat.print', $t->kode_transaksi) }}" class="btn btn-sm btn-primary">Print</a>
                                                    @if (Auth::guard('admin')->check())
                                                        <a href="{{ route("Ubah.trasaksi" , $t->id_transaksi ) }}" class="btn btn-sm btn-primary">Edit</a>
                                                        <form action="{{ route('Hapus.trasaksi', $t->id_transaksi) }}" method="POST" 
                                                              onsubmit="return confirm('Yakin mau hapus siswa ini?')" style="display:inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-primary" style="background-color:red;">Hapus</button>
                                                        </form>
                                                    @endif
                                                </td>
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
                                                <td>-</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div>
                            <p>Contoh Penanggung Transaksi</p>
                            <p><i>'Admin'</i> = Superadmin yang Input Transaksi</p>
                            <p><i>'Nama Petugas'</i> = Petugas yang Input Transaksi</p>
                            <p><i>'Admin & Nama Petugas' </i> = Petugas yang Input Transaksi lalu di edit oleh Superadmin</p>
                        </div>
                    </div>
    <script src="/js/data.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/datatables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

@endsection
        {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="/js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="/js/datatables-simple-demo.js"></script> --}}


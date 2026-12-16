@extends('dashboard')

@section('title', 'Rekening')
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="/css/views.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
@section('datarek')
<style>
  
</style>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Data Rekening</h1>
                        <ol class="breadcrumb mb-4">
                            <a href="index.html">Dashboard</a>
                            Data Rekening
                        </ol>
                        <a href="{{ route('input.input_rek') }}"  class="zee">Tambah Rekning</a>
                        <br>

                        <br>
                        @if(session('success'))
                            <p style="color: green">{{ session('success') }}</p>
                        @endif
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable Rekening
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Saldo</th>
                                            <th>Tahun Daftar</th>
                                            <th>Dibuat Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nama Siswa</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Saldo</th>
                                            <th>Tahun Daftar</th>
                                            <th>Dibuat Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @forelse($rekening as $r)
                                            <tr>
                                                <td>{{ $r->siswa->nama ?? '-' }}</td>
                                                <td>{{ $r->username ?? '-' }}</td>
                                                <td>{{ $r->email ?? '-' }}</td>
                                                <td>Rp {{ number_format($r->saldo, 0, ',', '.') }}</td>
                                                <td>{{ $r->tahun_daftar }}</td>
                                                <td>{{ $r->created_at}}</td>
                                                <td>
                                                    <a href="{{ route("Ubah.rek" , $r->id_rekening ) }}" class="btn btn-sm btn-primary">Edit</a>
                                                    <form action="{{ route('Hapus.rek', $r->id_rekening) }}" method="POST" onsubmit="return confirm('Yakin mau hapus Rekening ini?')" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-primary" style="background-color:red;">Hapus</button>
                                                    </form>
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
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
    <script src="js/data.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/datatables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

@endsection
        {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="/js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="/js/datatables-simple-demo.js"></script> --}}
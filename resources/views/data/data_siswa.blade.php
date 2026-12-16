@extends('dashboard')

@section('title', 'Siswa')
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="/css/views.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
@section('datasw')
<style>
  
</style>
                    <div class="containers-fluid px-4">
                        <h1 class="mt-4">Data Siswa</h1>
                        <ol class="breadcrumb mb-4">
                            <a href="index.html">Dashboard</a>
                            Data Siswa
                        </ol>
                        <a href="{{ route('siswa.input_siswa')}}" class="zee">Tambah Siswa</a>
                        <br>
                        <br>
                        <div class="card p-3 shadow-sm">
                            <h5><i class="fas fa-file-excel text-success"></i> Import Data Siswa dari Excel</h5>
                            <p class="text-muted small">Unggah file .ods berisi kolom Nis, Nama, Jurusan.</p>
                        
                            <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                                @csrf
                                <input type="file" name="file" accept=".ods,.xlsx,.xls" class="form-control" required>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-paper-plane"></i> Kirim
                                </button>
                            </form>
                        </div>
                        <br>
                        @if(session('success'))
                            <p style="color: green">{{ session('success') }}</p>
                        @endif
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable Siswa
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Nis</th>
                                            <th>Nama</th>
                                            <th>Jurusan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nis</th>
                                            <th>Nama</th>
                                            <th>Jurusan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        @forelse($siswa as $s)
                                            <tr>
                                                <td>{{ $s->nis }}</td>
                                                <td>{{ $s->nama }}</td>
                                                <td>{{ $s->jurusan }}</td>
                                                <td>
                                                    <a href="{{ route("Ubah.siswa" , $s->id_siswa ) }}" class="btn btn-sm btn-primary">Edit</a>
                                                    <form action="{{ route('Hapus.siswa', $s->id_siswa) }}" method="POST" onsubmit="return confirm('Yakin mau hapus siswa ini?')" style="display:inline">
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


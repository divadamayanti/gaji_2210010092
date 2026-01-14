@extends('adminlte::page')

@section('title', 'Data Jabatan Karyawan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right">
                        Tambah Jabatan Karyawan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableJabatanKaryawan" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NIK</th>
                                    <th>NAMA KARYAWAN</th>
                                    <th>NAMA JABATAN</th>
                                    <th>TANGGAL MULAI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatanKaryawan as $item)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $item->karyawan->nik ?? '-' }}</td>
                                        <td>{{ $item->karyawan->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $item->jabatan->nama_jabatan ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('jabatan-karyawan.destroy', $item->id) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                <a href="{{ route('jabatan-karyawan.edit', $item->id) }}" class="btn btn-md btn-warning">
                                                    EDIT
                                                </a>
                                                <button type="submit" class="btn btn-md btn-danger"
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('adminlte_css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
@stop

@section('adminlte_js')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tableJabatanKaryawan').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                },
                responsive: true,
                lengthChange: true,
                autoWidth: false,
                pageLength: 10,
                order: [[0, "asc"]]
            });
        });
    </script>
@stop


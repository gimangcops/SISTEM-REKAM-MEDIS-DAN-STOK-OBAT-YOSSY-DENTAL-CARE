@extends('layouts.app')
@section('title', 'Assign Tim Medis - YDC')
@section('menuAssignTimmedis', 'active')
@section('content-title', 'Daftar Penugasan Tim Medis')

@section('content')
    <div class="content-title">
        <p class="text-title">@yield('content-title', '')</p>
        <button class="button-create">Create</button>
    </div>
    <hr class="content-line">
    <div class="content-container">
        <table id="myTable" class="stripe hover row-border content-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No File</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>AstDok I</th>
                    <th>AstDok II</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekammediks as $rekammedik)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $rekammedik->no_file }}</td>
                        <td>{{ $rekammedik->created_at }}</td>
                        <td>{{ $rekammedik->pasien->nama }}</td>
                        <td>{{ $rekammedik->dokter->nama ?? '' }}</td>
                        <td>{{ $rekammedik->asistendokter1->nama ?? '' }}</td>
                        <td>{{ $rekammedik->asistendokter2->nama ?? '' }}</td>
                        <td>C | U | D</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                // config options
            });
        });
    </script>
@endsection

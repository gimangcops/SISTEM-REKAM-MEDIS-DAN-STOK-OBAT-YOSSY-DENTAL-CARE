@extends('layouts.app')
@section('title', 'Nilai & Gaji - YDC')
@section('menuPenilaianuser', 'active')
@section('content-title', 'Daftar Nilai & Gaji Karyawan')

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
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Tanggal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penilaianusers as $penilaianuser)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penilaianuser->user->nama }}</td>
                        <td>{{ $penilaianuser->user->role }}</td>
                        <td>{{ $penilaianuser->created_at }}</td>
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

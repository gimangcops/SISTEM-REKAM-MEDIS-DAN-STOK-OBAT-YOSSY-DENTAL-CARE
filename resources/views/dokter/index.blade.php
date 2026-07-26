@extends('layouts.app')
@section('title', 'Dokter - YDC')
@section('menuDokter', 'active')
@section('content-title', 'Daftar Dokter')

@section('content')
<div class="content-title">
    <p class="text-title">@yield('content-title', '')</p>
    <button
        type="button"
        class="btn btn-primary"
        data-toggle="modal"
        data-target="#createModal">

        <i class="fas fa-plus"></i>
        Create Dokter

    </button>
</div>
<hr class="content-line">

<div class="content-container">
    <table id="myTable" class="stripe hover row-border content-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>No Hp</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dokters as $dokter)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="text-align: center"><img src="{{ asset('img/foto_profile/' . $dokter->foto_profile) }}"
                        style="height:100px"></td>
                <td>{{ $dokter->nik }}</td>
                <td>{{ $dokter->nama }}</td>
                <td>{{ $dokter->no_hp }}</td>
                <td>{{ $dokter->email }}</td>
                <td class="text-center">

                    <!-- Edit -->
                    <button
                        type="button"
                        class="btn btn-warning btn-sm"
                        data-toggle="modal"
                        data-target="#editModal{{ $dokter->id }}">

                        <i class="fas fa-edit"></i>

                    </button>

                    <!-- Delete -->
                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-toggle="modal"
                        data-target="#deleteModal{{ $dokter->id }}">

                        <i class="fas fa-trash"></i>

                    </button>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<!-- Modal Create -->
<div class="modal fade"
    id="createModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="createModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"
        role="document">

        <div class="modal-content">

            <form action="{{ route('dokter.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <!-- Header -->
                <div class="modal-header">

                    <h5 class="modal-title" id="createModalLabel">
                        Tambah Dokter
                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <!-- Body -->
                <div class="modal-body">

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>No ID</label>
                            <input
                                type="text"
                                class="form-control"
                                name="no_id"
                                required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Foto Profile</label>
                            <input
                                type="file"
                                class="form-control"
                                name="foto_profile">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Username</label>
                            <input
                                type="text"
                                class="form-control"
                                name="username"
                                required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                required>
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>NIK</label>
                            <input
                                type="text"
                                class="form-control"
                                name="nik"
                                required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Nama</label>
                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                required>
                        </div>

                    </div>

                    <!-- Role otomatis Dokter -->
                    <input
                        type="hidden"
                        name="role"
                        value="Dokter">

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Status</label>

                            <select
                                class="form-control"
                                name="status"
                                required>

                                <option value="Aktif">
                                    Aktif
                                </option>

                                <option value="Tidak Aktif">
                                    Tidak Aktif
                                </option>

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Jenis Kelamin</label>

                            <select
                                class="form-control"
                                name="jenis_kelamin">

                                <option value="">-- Pilih --</option>

                                <option value="Laki-laki">
                                    Laki-laki
                                </option>

                                <option value="Perempuan">
                                    Perempuan
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Tempat Lahir</label>

                            <input
                                type="text"
                                class="form-control"
                                name="tempat_lahir">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Tanggal Lahir</label>

                            <input
                                type="date"
                                class="form-control"
                                name="tgl_lahir">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>No HP</label>

                            <input
                                type="text"
                                class="form-control"
                                name="no_hp">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Email</label>

                            <input
                                type="email"
                                class="form-control"
                                name="email">

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Alamat</label>

                        <textarea
                            class="form-control"
                            name="alamat"
                            rows="3"></textarea>

                    </div>

                    <div class="form-group">

                        <label>Catatan</label>

                        <textarea
                            class="form-control"
                            name="catatan"
                            rows="3"></textarea>

                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>

                        Simpan Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@foreach($dokters as $dokter)
<div class="modal fade"
    id="deleteModal{{ $dokter->id }}">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5>Hapus Dokter</h5>

                <button
                    type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="modal-body text-center">

                <i class="fas fa-trash-alt fa-4x text-danger mb-3"></i>

                <p>

                    Apakah Anda yakin ingin menghapus

                    <strong>{{ $dokter->nama }}</strong> ?

                </p>

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Batal

                </button>

                <form
                    action="{{ route('dokter.destroy',$dokter->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger">

                        <i class="fas fa-trash"></i>

                        Hapus

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
@endforeach

@foreach ($dokters as $dokter)

<!-- Modal Edit -->
<div class="modal fade"
    id="editModal{{ $dokter->id }}"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editModalLabel{{ $dokter->id }}"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <form action="{{ route('dokter.update',$dokter->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Header -->
                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Dokter
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <!-- Body -->
                <div class="modal-body" style="max-height:70vh;overflow-y:auto;">

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>No ID</label>
                            <input
                                type="text"
                                class="form-control"
                                name="no_id"
                                value="{{ $dokter->no_id }}"
                                required>
                        </div>

                        <div class="form-group col-md-6">

                            <label>Foto Profile</label>

                            @if($dokter->foto_profile)

                            <div class="mb-2">

                                <img
                                    src="{{ asset('img/foto_profile/'.$dokter->foto_profile) }}"
                                    style="height:100px"
                                    class="img-thumbnail">

                            </div>

                            @endif

                            <input
                                type="file"
                                class="form-control"
                                name="foto_profile">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Username</label>

                            <input
                                type="text"
                                class="form-control"
                                name="username"
                                value="{{ $dokter->username }}"
                                required>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Password</label>

                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                placeholder="Kosongkan jika tidak diganti">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>NIK</label>

                            <input
                                type="text"
                                class="form-control"
                                name="nik"
                                value="{{ $dokter->nik }}"
                                required>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Nama</label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                value="{{ $dokter->nama }}"
                                required>

                        </div>

                    </div>

                    <input
                        type="hidden"
                        name="role"
                        value="Dokter">

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Status</label>

                            <select
                                class="form-control"
                                name="status">

                                <option value="Aktif"
                                    {{ $dokter->status=='Aktif' ? 'selected':'' }}>
                                    Aktif
                                </option>

                                <option value="Tidak Aktif"
                                    {{ $dokter->status=='Tidak Aktif' ? 'selected':'' }}>
                                    Tidak Aktif
                                </option>

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Jenis Kelamin</label>

                            <select
                                class="form-control"
                                name="jenis_kelamin">

                                <option value="">-- Pilih --</option>

                                <option value="Laki-laki"
                                    {{ $dokter->jenis_kelamin=='Laki-laki' ? 'selected':'' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ $dokter->jenis_kelamin=='Perempuan' ? 'selected':'' }}>
                                    Perempuan
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Tempat Lahir</label>

                            <input
                                type="text"
                                class="form-control"
                                name="tempat_lahir"
                                value="{{ $dokter->tempat_lahir }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Tanggal Lahir</label>

                            <input
                                type="date"
                                class="form-control"
                                name="tgl_lahir"
                                value="{{ $dokter->tgl_lahir }}">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>No HP</label>

                            <input
                                type="text"
                                class="form-control"
                                name="no_hp"
                                value="{{ $dokter->no_hp }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Email</label>

                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                value="{{ $dokter->email }}">

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Alamat</label>

                        <textarea
                            class="form-control"
                            name="alamat"
                            rows="3">{{ $dokter->alamat }}</textarea>

                    </div>

                    <div class="form-group">

                        <label>Catatan</label>

                        <textarea
                            class="form-control"
                            name="catatan"
                            rows="3">{{ $dokter->catatan }}</textarea>

                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn btn-warning">

                        <i class="fas fa-save"></i>
                        Update Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endforeach
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

<script>
    $(document).ready(function() {
        $('#myTable').DataTable({
            // config options
        });
    });
</script>
@endsection
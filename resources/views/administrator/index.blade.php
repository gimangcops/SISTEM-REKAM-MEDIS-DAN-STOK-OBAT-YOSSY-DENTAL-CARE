@extends('layouts.app')
@section('title', 'Administrator - YDC')
@section('menuAdministrator', 'active')
@section('content-title', 'Daftar Administrator')

@section('content')
<div class="content-title">
    <p class="text-title">@yield('content-title', '')</p>
    <button
        type="button"
        class="btn btn-primary"
        data-toggle="modal"
        data-target="#createModal">

        <i class="fas fa-plus"></i>
        Create Data Administrator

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
            @foreach ($administrators as $administrator)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="text-align: center"><img
                        src="{{ asset('img/foto_profile/' . $administrator->foto_profile) }}" style="height:100px">
                </td>
                <td>{{ $administrator->nik }}</td>
                <td>{{ $administrator->nama }}</td>
                <td>{{ $administrator->no_hp }}</td>
                <td>{{ $administrator->email }}</td>
                <td class="text-center">

                    <!-- Detail -->
                    <button
                        type="button"
                        class="btn btn-info btn-sm"
                        title="Detail"
                        data-toggle="modal"
                        data-target="#detailModal{{ $administrator->id }}">
                        <i class="fas fa-eye"></i>
                    </button>

                    <!-- Edit -->
                    <button
                        type="button"
                        class="btn btn-warning btn-sm"
                        title="Edit"
                        data-toggle="modal"
                        data-target="#editModal{{ $administrator->id }}">
                        <i class="fas fa-edit"></i>
                    </button>

                    <!-- Delete -->
                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        title="Hapus"
                        data-toggle="modal"
                        data-target="#deleteModal{{ $administrator->id }}">
                        <i class="fas fa-trash"></i>
                    </button>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Create -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">

        <div class="modal-content">

            <form action="{{ route('administrator.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">
                        Tambah Administrator
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <!-- Body -->
                <div class="modal-body">

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>No ID</label>
                            <input type="text" class="form-control" name="no_id" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Foto Profile</label>
                            <input type="file" class="form-control" name="foto_profile">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>NIK</label>
                            <input type="text" class="form-control" name="nik" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Role</label>

                            <select class="form-control" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="Dokter">Dokter</option>
                                <option value="Asisten Dokter">Asisten Dokter</option>
                                <option value="Staff Administrasi">Staff Administrasi</option>
                                <option value="Administrator">Administrator</option>
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Status</label>

                            <select class="form-control" name="status" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Tempat Lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tgl_lahir">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Jenis Kelamin</label>

                            <select class="form-control" name="jenis_kelamin">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label>No Handphone</label>
                            <input type="text" class="form-control" name="no_hp">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Alamat</label>
                            <input type="text" class="form-control" name="alamat">
                        </div>

                    </div>

                    <div class="form-group">
                        <label>Catatan</label>

                        <textarea
                            class="form-control"
                            name="catatan"
                            rows="4"></textarea>
                    </div>

                </div>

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
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Modal Delete -->
@foreach($administrators as $administrator)
<div class="modal fade"
    id="deleteModal{{ $administrator->id }}"
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">
                    Hapus Administrator
                </h5>

                <button
                    type="button"
                    class="close text-white"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="modal-body text-center">

                <i class="fas fa-trash-alt fa-4x text-danger mb-3"></i>

                <h5>Apakah Anda yakin?</h5>

                <p>
                    Administrator
                    <strong>{{ $administrator->nama }}</strong>
                    akan dihapus.
                </p>

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Batal

                </button>

                <form
                    action="{{ route('administrator.destroy',$administrator->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger">

                        <i class="fas fa-trash"></i>

                        Hapus

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<!-- Modal Edit -->
<div class="modal fade"
    id="editModal{{ $administrator->id }}"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editModalLabel{{ $administrator->id }}"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <form action="{{ route('administrator.update', $administrator->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Header -->
                <div class="modal-header">

                    <h5 class="modal-title" id="editModalLabel{{ $administrator->id }}">
                        Edit Administrator
                    </h5>

                    <button type="button"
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
                            <input type="text"
                                class="form-control"
                                name="no_id"
                                value="{{ $administrator->no_id }}"
                                required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Foto Profile</label>

                            @if($administrator->foto_profile)
                            <img src="{{ asset('img/foto_profile/'.$administrator->foto_profile) }}"
                                class="img-thumbnail mb-2"
                                style="height:100px">
                            @endif

                            <input type="file"
                                class="form-control"
                                name="foto_profile">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Username</label>
                            <input type="text"
                                class="form-control"
                                name="username"
                                value="{{ $administrator->username }}"
                                required>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Password</label>
                            <input type="password"
                                class="form-control"
                                name="password"
                                placeholder="Kosongkan jika tidak diubah">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>NIK</label>
                            <input type="text"
                                class="form-control"
                                name="nik"
                                value="{{ $administrator->nik }}">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Nama</label>
                            <input type="text"
                                class="form-control"
                                name="nama"
                                value="{{ $administrator->nama }}">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Role</label>

                            <select class="form-control" name="role">

                                <option value="Dokter" {{ $administrator->role=='Dokter'?'selected':'' }}>
                                    Dokter
                                </option>

                                <option value="Asisten Dokter" {{ $administrator->role=='Asisten Dokter'?'selected':'' }}>
                                    Asisten Dokter
                                </option>

                                <option value="Staff Administrasi" {{ $administrator->role=='Staff Administrasi'?'selected':'' }}>
                                    Staff Administrasi
                                </option>

                                <option value="Administrator" {{ $administrator->role=='Administrator'?'selected':'' }}>
                                    Administrator
                                </option>

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Status</label>

                            <select class="form-control" name="status">

                                <option value="Aktif"
                                    {{ $administrator->status=='Aktif'?'selected':'' }}>
                                    Aktif
                                </option>

                                <option value="Tidak Aktif"
                                    {{ $administrator->status=='Tidak Aktif'?'selected':'' }}>
                                    Tidak Aktif
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Tempat Lahir</label>

                            <input type="text"
                                class="form-control"
                                name="tempat_lahir"
                                value="{{ $administrator->tempat_lahir }}">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Tanggal Lahir</label>

                            <input type="date"
                                class="form-control"
                                name="tgl_lahir"
                                value="{{ $administrator->tgl_lahir }}">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Jenis Kelamin</label>

                            <select class="form-control"
                                name="jenis_kelamin">

                                <option value="Laki-laki"
                                    {{ $administrator->jenis_kelamin=='Laki-laki'?'selected':'' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ $administrator->jenis_kelamin=='Perempuan'?'selected':'' }}>
                                    Perempuan
                                </option>

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>No HP</label>

                            <input type="text"
                                class="form-control"
                                name="no_hp"
                                value="{{ $administrator->no_hp }}">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Email</label>

                            <input type="email"
                                class="form-control"
                                name="email"
                                value="{{ $administrator->email }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Alamat</label>

                            <input type="text"
                                class="form-control"
                                name="alamat"
                                value="{{ $administrator->alamat }}">

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Catatan</label>

                        <textarea
                            class="form-control"
                            name="catatan"
                            rows="4">{{ $administrator->catatan }}</textarea>

                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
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
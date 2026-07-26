@extends('layouts.app')
@section('title', 'Pasien - YDC')
@section('menuPasien', 'active')
@section('content-title', 'Daftar Pasien')

@section('content')
<div class="content-title">
    <p class="text-title">@yield('content-title', '')</p>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
        Create Data Pasien
    </button>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">ISI FORM PASIEN</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('registrasiPasien') }}">
                    @csrf
                    <table>
                        <div class="form-group">
                            <label for="nama">No Registrasi</label>
                            <input type="text" class="form-control" id="noreg" name="noreg" placeholder="Masukkan nomor registrasi" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Tanggal Registrasi</label>
                            <input type="date" class="form-control" id="tgl" name="tgl" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nomor Induk Kependudukan</label>
                            <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan NIK" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nama Pasien</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama pasien" required>
                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">
                                <label for="tempatLahir">Tempat Lahir</label>
                                <input type="text" class="form-control"
                                    id="tempatLahir"
                                    name="tempatLahir"
                                    placeholder="Masukkan tempat lahir"
                                    required>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="tanggalLahir">Tanggal Lahir</label>
                                <input type="date" class="form-control"
                                    id="tanggalLahir"
                                    name="tanggalLahir"
                                    required>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="nama">Jenis Kelamis</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nomor Handphone</label>
                            <input type="text" class="form-control" id="hp" name="hp" placeholder="Masukkan nomor handphone" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Email Pasien</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Masukkan email pasien">
                        </div>

                        <div class="form-group">
                            <label for="nama">Alamat Tempat Tinggal</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan alamat tempat tinggal" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nomor Telpon Rumah</label>
                            <input type="text" class="form-control" id="telpRumah" name="telpRumah" placeholder="Masukkan nomor telepon rumah">
                        </div>

                        <div class="form-group">
                            <label for="nama">Pekerjaan</label>
                            <input type="text" class="form-control" id="pekerjaan" name="pekerjaan" placeholder="Masukkan pekerjaan pasien" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nama Kantor</label>
                            <input type="text" class="form-control" id="namaKantor" name="namaKantor" placeholder="Masukkan nama kantor">
                        </div>

                        <div class="form-group">
                            <label for="nama">Alamat Kantor</label>
                            <input type="text" class="form-control" id="alamatKantor" name="alamatKantor" placeholder="Masukkan alamat kantor">
                        </div>

                        <div class="form-group">
                            <label for="nama">Telepon Kantor</label>
                            <input type="text" class="form-control" id="telpKantor" name="telpKantor" placeholder="Masukkan telepon kantor">
                        </div>

                        <div class="form-group">
                            <label for="alamat">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan pasien" required></textarea>
                        </div>
                    </table>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach($pasiens as $pasien)
<div class="modal fade" id="editModal{{ $pasien->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Data Pasien</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">

                    @csrf
                    @method('PUT')
                    <div class="modal-body">

                        <div class="form-group">
                            <label>No Registrasi</label>
                            <input type="text" class="form-control"
                                name="noreg"
                                value="{{ $pasien->no_reg }}">
                        </div>

                        <div class="form-group">
                            <label>Tanggal Registrasi</label>
                            <input type="date"
                                class="form-control"
                                name="tgl"
                                value="{{ $pasien->tgl_reg }}">
                        </div>

                        <div class="form-group">
                            <label>NIK</label>
                            <input type="text"
                                class="form-control"
                                name="nik"
                                value="{{ $pasien->nik }}">
                        </div>

                        <div class="form-group">
                            <label>Nama Pasien</label>
                            <input type="text"
                                class="form-control"
                                name="nama"
                                value="{{ $pasien->nama }}">
                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">
                                <label>Tempat Lahir</label>
                                <input type="text"
                                    class="form-control"
                                    name="tempatLahir"
                                    value="{{ $pasien->tempat_lahir }}">
                            </div>

                            <div class="form-group col-md-6">
                                <label>Tanggal Lahir</label>
                                <input type="date"
                                    class="form-control"
                                    name="tanggalLahir"
                                    value="{{ $pasien->tgl_lahir }}">
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label>

                            <select class="form-control"
                                name="jenis_kelamin">

                                <option value="Laki-laki"
                                    {{ $pasien->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ $pasien->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>No Handphone</label>
                            <input type="text"
                                class="form-control"
                                name="hp"
                                value="{{ $pasien->no_hp }}">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                class="form-control"
                                name="email"
                                value="{{ $pasien->email }}">
                        </div>

                        <div class="form-group">
                            <label>Alamat Rumah</label>
                            <textarea
                                class="form-control"
                                name="alamat"
                                rows="3">{{ $pasien->alamat_rumah }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Telepon Rumah</label>
                            <input type="text"
                                class="form-control"
                                name="telpRumah"
                                value="{{ $pasien->telp_rumah }}">
                        </div>

                        <div class="form-group">
                            <label>Pekerjaan</label>
                            <input type="text"
                                class="form-control"
                                name="pekerjaan"
                                value="{{ $pasien->pekerjaan }}">
                        </div>

                        <div class="form-group">
                            <label>Nama Kantor</label>
                            <input type="text"
                                class="form-control"
                                name="namaKantor"
                                value="{{ $pasien->nama_kantor }}">
                        </div>

                        <div class="form-group">
                            <label>Alamat Kantor</label>
                            <textarea
                                class="form-control"
                                name="alamatKantor"
                                rows="3">{{ $pasien->alamat_kantor }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Telepon Kantor</label>
                            <input type="text"
                                class="form-control"
                                name="telpKantor"
                                value="{{ $pasien->telp_kantor }}">
                        </div>

                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea
                                class="form-control"
                                name="catatan"
                                rows="3">{{ $pasien->catatan }}</textarea>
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
                            Update Data
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@foreach($pasiens as $pasien)

<div class="modal fade"
    id="deleteModal{{ $pasien->id }}"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">
                    Konfirmasi Hapus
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
                    Data pasien
                    <strong>{{ $pasien->nama }}</strong>
                    akan dihapus permanen.
                </p>

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Batal

                </button>

                <form
                    action="{{ route('pasien.destroy',$pasien->id) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger">

                        <i class="fas fa-trash"></i>

                        Ya, Hapus

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endforeach


<hr class="content-line">
<div class="content-container">
    <table id="myTable" class="stripe hover row-border content-table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>No Reg</th>
                <th>Nama</th>
                <th>No Hp</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pasiens as $pasien)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pasien->nik }}</td>
                <td>{{ $pasien->no_reg }}</td>
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->no_hp }}</td>
                <td>{{ $pasien->email }}</td>
                <td>

                    <button
                        class="btn btn-warning btn-sm"
                        data-toggle="modal"
                        data-target="#editModal{{ $pasien->id }}">
                        <i class="fas fa-edit"></i>
                    </button>

                    <button
                        class="btn btn-danger btn-sm"
                        data-toggle="modal"
                        data-target="#deleteModal{{ $pasien->id }}">
                        <i class="fas fa-trash"></i>
                    </button>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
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
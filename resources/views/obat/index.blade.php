@extends('layouts.app')
@section('title', 'Obat - YDC')
@section('menuObat', 'active')
@section('content-title', 'Daftar Obat')

@section('content')
<div class="content-title">

    <p class="text-title">@yield('content-title')</p>

    <button
        type="button"
        class="btn btn-primary"
        data-toggle="modal"
        data-target="#createModal">

        <i class="fas fa-plus"></i>
        Create Obat

    </button>

</div>
<hr class="content-line">

<div class="content-container">

    <table id="myTable" class="stripe hover row-border content-table">

        <thead>

            <tr>

                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Golongan</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($obats as $obat)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $obat->kode }}</td>

                <td>{{ $obat->nama }}</td>

                <td>{{ $obat->jenis }}</td>

                <td>{{ $obat->golongan }}</td>

                <td>{{ $obat->stok_formatted }}</td>

                <td>{{ $obat->harga_jual_formatted }}</td>

                <td class="text-center">

                    <button
                        class="btn btn-warning btn-sm"
                        data-toggle="modal"
                        data-target="#editModal{{ $obat->id }}">

                        <i class="fas fa-edit"></i>

                    </button>

                    <button
                        class="btn btn-danger btn-sm"
                        data-toggle="modal"
                        data-target="#deleteModal{{ $obat->id }}">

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
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                action="{{ route('obat.store') }}"
                method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">

                        Tambah Obat

                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body" style="max-height:70vh; overflow-y:auto;">

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Kode Obat</label>

                            <input
                                type="text"
                                class="form-control"
                                name="kode"
                                required>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Nama Obat</label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                required>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Jenis</label>

                            <input
                                type="text"
                                class="form-control"
                                name="jenis">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Golongan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="golongan">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Satuan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="satuan">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Stok</label>

                            <input
                                type="number"
                                class="form-control"
                                name="stok"
                                min="0">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Lokasi Penyimpanan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="lokasi_penyimpanan">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Harga Jual</label>

                            <input
                                type="number"
                                class="form-control"
                                name="harga_jual"
                                min="0">

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Data Lain</label>

                        <textarea
                            class="form-control"
                            name="data_lain"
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

@foreach($obats as $obat)

<div class="modal fade"
    id="editModal{{ $obat->id }}"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form
                action="{{ route('obat.update',$obat->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Obat
                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body" style="max-height:70vh; overflow-y:auto;">

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Kode Obat</label>

                            <input
                                type="text"
                                class="form-control"
                                name="kode"
                                value="{{ $obat->kode }}"
                                required>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Nama Obat</label>

                            <input
                                type="text"
                                class="form-control"
                                name="nama"
                                value="{{ $obat->nama }}"
                                required>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Jenis</label>

                            <input
                                type="text"
                                class="form-control"
                                name="jenis"
                                value="{{ $obat->jenis }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Golongan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="golongan"
                                value="{{ $obat->golongan }}">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Satuan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="satuan"
                                value="{{ $obat->satuan }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Stok</label>

                            <input
                                type="number"
                                class="form-control"
                                name="stok"
                                value="{{ $obat->stok }}">

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Lokasi Penyimpanan</label>

                            <input
                                type="text"
                                class="form-control"
                                name="lokasi_penyimpanan"
                                value="{{ $obat->lokasi_penyimpanan }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Harga Jual</label>

                            <input
                                type="number"
                                class="form-control"
                                name="harga_jual"
                                value="{{ $obat->harga_jual }}">

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Data Lain</label>

                        <textarea
                            class="form-control"
                            name="data_lain"
                            rows="3">{{ $obat->data_lain }}</textarea>

                    </div>

                    <div class="form-group">

                        <label>Catatan</label>

                        <textarea
                            class="form-control"
                            name="catatan"
                            rows="3">{{ $obat->catatan }}</textarea>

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

@foreach($obats as $obat)

<div class="modal fade"
    id="deleteModal{{ $obat->id }}"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">

                    Hapus Obat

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

                    Data obat

                    <strong>{{ $obat->nama }}</strong>

                    akan dihapus.

                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Batal

                </button>

                <form
                    action="{{ route('obat.destroy',$obat->id) }}"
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
@extends('layouts.app')
@section('title', 'Rekam Medik - YDC')
@section('menuRekammedik', 'active')
@section('content-title', 'Daftar Rekam Medik')

@section('content')
<div class="content-title">

    <p class="text-title">@yield('content-title')</p>

    <button
        type="button"
        class="btn btn-primary"
        data-toggle="modal"
        data-target="#createModal">

        <i class="fas fa-plus"></i>

        Create Rekam Medik

    </button>

</div>

<hr class="content-line">
<div class="content-container">

    <table id="myTable" class="stripe hover row-border content-table">

        <thead>

            <tr>

                <th>No</th>
                <th>No File</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Asisten 1</th>
                <th>Tanggal</th>
                <th>Remark</th>
                <th>Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($rekammediks as $rekammedik)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $rekammedik->no_file }}</td>

                <td>{{ $rekammedik->pasien->nama ?? '-' }}</td>

                <td>{{ $rekammedik->dokter->nama ?? '-' }}</td>

                <td>{{ $rekammedik->asistendokter1->nama ?? '-' }}</td>

                <td>{{ $rekammedik->created_at->format('d-m-Y') }}</td>

                <td>{{ $rekammedik->remark }}</td>

                <td class="text-center">

                    <button
                        class="btn btn-warning btn-sm"
                        data-toggle="modal"
                        data-target="#editModal{{ $rekammedik->id }}">

                        <i class="fas fa-edit"></i>

                    </button>

                    <button
                        class="btn btn-danger btn-sm"
                        data-toggle="modal"
                        data-target="#deleteModal{{ $rekammedik->id }}">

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

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content">

            <form
                action="{{ route('rekammedik.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <!-- Header -->
                <div class="modal-header">

                    <h5 class="modal-title" id="createModalLabel">

                        Tambah Rekam Medik

                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <!-- Body -->
                <div class="modal-body" style="max-height:70vh;overflow-y:auto;">

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>No File</label>

                            <input
                                type="text"
                                class="form-control"
                                name="no_file"
                                required>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Golongan Darah</label>

                            <select
                                class="form-control"
                                name="golongan_darah">

                                <option value="">-- Pilih --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Pasien</label>

                            <select
                                class="form-control"
                                name="pasien_id"
                                required>

                                <option value="">-- Pilih Pasien --</option>

                                @foreach($pasiens as $pasien)

                                <option value="{{ $pasien->id }}">

                                    {{ $pasien->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Dokter</label>

                            <select
                                class="form-control"
                                name="dokter_id"
                                required>

                                <option value="">-- Pilih Dokter --</option>

                                @foreach($dokters as $dokter)

                                <option value="{{ $dokter->id }}">

                                    {{ $dokter->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Asisten Dokter 1</label>

                            <select
                                class="form-control"
                                name="asistendokter1_id">

                                <option value="">-- Pilih Asisten --</option>

                                @foreach($asistens as $asisten)

                                <option value="{{ $asisten->id }}">

                                    {{ $asisten->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Asisten Dokter 2</label>

                            <select
                                class="form-control"
                                name="asistendokter2_id">

                                <option value="">-- Pilih Asisten --</option>

                                @foreach($asistens as $asisten)

                                <option value="{{ $asisten->id }}">

                                    {{ $asisten->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Tekanan Darah</label>

                            <input
                                type="text"
                                class="form-control"
                                name="tekanan_darah"
                                placeholder="Contoh : 120/80">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Keterangan Tekanan Darah</label>

                            <select
                                class="form-control"
                                name="ket_tekanan_darah"
                                required>

                                <option value="">-- Pilih --</option>
                                <option value="Normal">Normal</option>
                                <option value="Hipotensi">Hipotensi</option>
                                <option value="Hipertensi">Hipertensi</option>

                            </select>
                        </div>

                    </div>
                    <hr>

                    <h5 class="mb-3">
                        Riwayat Penyakit
                    </h5>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_penyakit_jantung"
                            value="1"
                            id="jantung">

                        <label class="form-check-label" for="jantung">

                            Penyakit Jantung

                        </label>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_diabetes"
                            value="1"
                            id="diabetes">

                        <label class="form-check-label" for="diabetes">

                            Diabetes

                        </label>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_haemophilia"
                            value="1"
                            id="haemophilia">

                        <label class="form-check-label" for="haemophilia">

                            Haemophilia

                        </label>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_hepatitis"
                            value="1"
                            id="hepatitis">

                        <label class="form-check-label" for="hepatitis">

                            Hepatitis

                        </label>

                    </div>

                    <div class="form-check mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_penyakit_lain"
                            value="1"
                            id="lain">

                        <label class="form-check-label" for="lain">

                            Penyakit Lain

                        </label>

                    </div>

                    <div class="form-group">

                        <label>Keterangan Penyakit Lain</label>

                        <textarea
                            class="form-control"
                            name="ket_penyakit_lain"
                            rows="2"></textarea>

                    </div>

                    <hr>

                    <h5 class="mb-3">
                        Riwayat Alergi
                    </h5>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_alergi_obat"
                            value="1"
                            id="alergiObat">

                        <label class="form-check-label" for="alergiObat">

                            Alergi Obat

                        </label>

                    </div>

                    <div class="form-group">

                        <label>Keterangan Alergi Obat</label>

                        <textarea
                            class="form-control"
                            name="ket_alergi_obat"
                            rows="2"></textarea>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_alergi_makanan"
                            value="1"
                            id="alergiMakanan">

                        <label class="form-check-label" for="alergiMakanan">

                            Alergi Makanan

                        </label>

                    </div>

                    <div class="form-group">

                        <label>Keterangan Alergi Makanan</label>

                        <textarea
                            class="form-control"
                            name="ket_alergi_makanan"
                            rows="2"></textarea>

                    </div>

                    <hr>

                    <div class="form-group">

                        <label>Odontogram (JSON/Text)</label>

                        <textarea
                            class="form-control"
                            name="odontogram"
                            rows="3"
                            placeholder="Kosongkan jika belum ada"></textarea>

                    </div>

                    <div class="form-group">

                        <label>Upload Odontogram</label>

                        <input
                            type="file"
                            class="form-control"
                            name="upload_odontogram">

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

                        <i class="fas fa-save"></i>

                        Simpan Rekam Medik

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@foreach($rekammediks as $rekammedik)

<div class="modal fade"
    id="editModal{{ $rekammedik->id }}"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editModalLabel{{ $rekammedik->id }}"
    aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content">

            <form
                action="{{ route('rekammedik.update',$rekammedik->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">

                        Edit Rekam Medik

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

                            <label>No File</label>

                            <input
                                type="text"
                                class="form-control"
                                name="no_file"
                                value="{{ $rekammedik->no_file }}"
                                required>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Golongan Darah</label>

                            <select
                                class="form-control"
                                name="golongan_darah">

                                <option value="A"
                                    {{ $rekammedik->golongan_darah=='A' ? 'selected':'' }}>
                                    A
                                </option>

                                <option value="B"
                                    {{ $rekammedik->golongan_darah=='B' ? 'selected':'' }}>
                                    B
                                </option>

                                <option value="AB"
                                    {{ $rekammedik->golongan_darah=='AB' ? 'selected':'' }}>
                                    AB
                                </option>

                                <option value="O"
                                    {{ $rekammedik->golongan_darah=='O' ? 'selected':'' }}>
                                    O
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Pasien</label>

                            <select
                                class="form-control"
                                name="pasien_id"
                                required>

                                @foreach($pasiens as $pasien)

                                <option
                                    value="{{ $pasien->id }}"
                                    {{ $rekammedik->pasien_id==$pasien->id ? 'selected':'' }}>

                                    {{ $pasien->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Dokter</label>

                            <select
                                class="form-control"
                                name="dokter_id"
                                required>

                                @foreach($dokters as $dokter)

                                <option
                                    value="{{ $dokter->id }}"
                                    {{ $rekammedik->dokter_id==$dokter->id ? 'selected':'' }}>

                                    {{ $dokter->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Asisten Dokter 1</label>

                            <select
                                class="form-control"
                                name="asistendokter1_id">

                                <option value="">-- Pilih --</option>

                                @foreach($asistens as $asisten)

                                <option
                                    value="{{ $asisten->id }}"
                                    {{ $rekammedik->asistendokter1_id==$asisten->id ? 'selected':'' }}>

                                    {{ $asisten->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-group col-md-6">

                            <label>Asisten Dokter 2</label>

                            <select
                                class="form-control"
                                name="asistendokter2_id">

                                <option value="">-- Pilih --</option>

                                @foreach($asistens as $asisten)

                                <option
                                    value="{{ $asisten->id }}"
                                    {{ $rekammedik->asistendokter2_id==$asisten->id ? 'selected':'' }}>

                                    {{ $asisten->nama }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-6">

                            <label>Tekanan Darah</label>

                            <input
                                type="text"
                                class="form-control"
                                name="tekanan_darah"
                                value="{{ $rekammedik->tekanan_darah }}">

                        </div>

                        <div class="form-group col-md-6">

                            <label>Keterangan Tekanan Darah</label>

                            <label>Keterangan Tekanan Darah</label>

                            <select
                                class="form-control"
                                name="ket_tekanan_darah">

                                <option value="Normal"
                                    {{ $rekammedik->ket_tekanan_darah=='Normal' ? 'selected' : '' }}>
                                    Normal
                                </option>

                                <option value="Hipotensi"
                                    {{ $rekammedik->ket_tekanan_darah=='Hipotensi' ? 'selected' : '' }}>
                                    Hipotensi
                                </option>

                                <option value="Hipertensi"
                                    {{ $rekammedik->ket_tekanan_darah=='Hipertensi' ? 'selected' : '' }}>
                                    Hipertensi
                                </option>

                            </select>

                        </div>

                    </div>
                    <hr>

                    <h5 class="mb-3">Riwayat Penyakit</h5>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_penyakit_jantung"
                            value="1"
                            id="jantung{{ $rekammedik->id }}"
                            {{ $rekammedik->is_penyakit_jantung ? 'checked' : '' }}>

                        <label class="form-check-label"
                            for="jantung{{ $rekammedik->id }}">

                            Penyakit Jantung

                        </label>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_diabetes"
                            value="1"
                            id="diabetes{{ $rekammedik->id }}"
                            {{ $rekammedik->is_diabetes ? 'checked' : '' }}>

                        <label class="form-check-label"
                            for="diabetes{{ $rekammedik->id }}">

                            Diabetes

                        </label>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_haemophilia"
                            value="1"
                            id="haemophilia{{ $rekammedik->id }}"
                            {{ $rekammedik->is_haemophilia ? 'checked' : '' }}>

                        <label class="form-check-label"
                            for="haemophilia{{ $rekammedik->id }}">

                            Haemophilia

                        </label>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_hepatitis"
                            value="1"
                            id="hepatitis{{ $rekammedik->id }}"
                            {{ $rekammedik->is_hepatitis ? 'checked' : '' }}>

                        <label class="form-check-label"
                            for="hepatitis{{ $rekammedik->id }}">

                            Hepatitis

                        </label>

                    </div>

                    <div class="form-check mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_penyakit_lain"
                            value="1"
                            id="penyakitLain{{ $rekammedik->id }}"
                            {{ $rekammedik->is_penyakit_lain ? 'checked' : '' }}>

                        <label class="form-check-label"
                            for="penyakitLain{{ $rekammedik->id }}">

                            Penyakit Lain

                        </label>

                    </div>

                    <div class="form-group">

                        <label>Keterangan Penyakit Lain</label>

                        <textarea
                            class="form-control"
                            name="ket_penyakit_lain"
                            rows="2">{{ $rekammedik->ket_penyakit_lain }}</textarea>

                    </div>

                    <hr>

                    <h5 class="mb-3">Riwayat Alergi</h5>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_alergi_obat"
                            value="1"
                            id="alergiObat{{ $rekammedik->id }}"
                            {{ $rekammedik->is_alergi_obat ? 'checked' : '' }}>

                        <label
                            class="form-check-label"
                            for="alergiObat{{ $rekammedik->id }}">

                            Alergi Obat

                        </label>

                    </div>

                    <div class="form-group">

                        <label>Keterangan Alergi Obat</label>

                        <textarea
                            class="form-control"
                            name="ket_alergi_obat"
                            rows="2">{{ $rekammedik->ket_alergi_obat }}</textarea>

                    </div>

                    <div class="form-check mb-2">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_alergi_makanan"
                            value="1"
                            id="alergiMakanan{{ $rekammedik->id }}"
                            {{ $rekammedik->is_alergi_makanan ? 'checked' : '' }}>

                        <label
                            class="form-check-label"
                            for="alergiMakanan{{ $rekammedik->id }}">

                            Alergi Makanan

                        </label>

                    </div>

                    <div class="form-group">

                        <label>Keterangan Alergi Makanan</label>

                        <textarea
                            class="form-control"
                            name="ket_alergi_makanan"
                            rows="2">{{ $rekammedik->ket_alergi_makanan }}</textarea>

                    </div>

                    <hr>

                    <div class="form-group">

                        <label>Odontogram (JSON/Text)</label>

                        <textarea
                            class="form-control"
                            name="odontogram"
                            rows="3">{{ is_array($rekammedik->odontogram) ? json_encode($rekammedik->odontogram) : $rekammedik->odontogram }}</textarea>

                    </div>

                    <div class="form-group">

                        <label>Upload Odontogram</label>

                        <input
                            type="file"
                            class="form-control"
                            name="upload_odontogram">

                        @if($rekammedik->upload_odontogram)

                        <small class="text-success">

                            File saat ini :
                            {{ $rekammedik->upload_odontogram }}

                        </small>

                        @endif

                    </div>

                    <div class="form-group">

                        <label>Catatan</label>

                        <textarea
                            class="form-control"
                            name="catatan"
                            rows="4">{{ $rekammedik->catatan }}</textarea>

                    </div>

                    <div class="form-group">

                        <label>Status Approval</label>

                        <select
                            class="form-control"
                            name="remark">

                            <option value="Not Yet"
                                {{ $rekammedik->remark=='Not Yet' ? 'selected':'' }}>

                                Not Yet

                            </option>

                            <option value="Approve"
                                {{ $rekammedik->remark=='Approve' ? 'selected':'' }}>

                                Approve

                            </option>

                        </select>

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

                        Update Rekam Medik

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endforeach

@foreach($rekammediks as $rekammedik)

<div class="modal fade"
    id="deleteModal{{ $rekammedik->id }}"
    tabindex="-1"
    role="dialog"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">

                    Hapus Rekam Medik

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

                    Rekam medik dengan No. File

                    <strong>{{ $rekammedik->no_file }}</strong>

                    milik pasien

                    <strong>{{ $rekammedik->pasien->nama }}</strong>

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
                    action="{{ route('rekammedik.destroy', $rekammedik->id) }}"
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
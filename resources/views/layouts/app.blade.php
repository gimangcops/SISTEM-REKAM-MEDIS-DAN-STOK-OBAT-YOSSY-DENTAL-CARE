@php
$user = \App\Models\User::find(session('id_current'));
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard - Yossy Dental Care</title>
    @vite('resources/sass/style-template.scss')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="layout-body">
    <div class="sidebar">
        <div class="profile-div">
            <img class="profile-img" src="{{ asset('img/foto_profile/' . session('fotoprofile_current')) }}"
                alt="">
        </div>
        <div class="profile-info">
            <p class="name-info">{{ session('nama_current') }}</p>
            <p class="role-info">{{ session('role_current') }}</p>
        </div>
        <hr class="line">
        <div class="menu-container">
            <a href="{{ route('dashboard') }}" class="menu-item @yield('menuDashboard')">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-bar-chart-line-fill" viewBox="0 0 16 16">
                    <path
                        d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1z" />
                </svg>
                <p>Dashboard</p>
            </a>
            <a href="{{ route('pasien.index') }}" class="menu-item @yield('menuPasien')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M64 96C81.7 96 96 110.3 96 128L96 352L320 352L320 224C320 206.3 334.3 192 352 192L512 192C565 192 608 235 608 288L608 512C608 529.7 593.7 544 576 544C558.3 544 544 529.7 544 512L544 448L96 448L96 512C96 529.7 81.7 544 64 544C46.3 544 32 529.7 32 512L32 128C32 110.3 46.3 96 64 96zM144 256C144 220.7 172.7 192 208 192C243.3 192 272 220.7 272 256C272 291.3 243.3 320 208 320C172.7 320 144 291.3 144 256z" />
                </svg>
                <p>Pasien</p>
            </a>
            <a href="{{ route('dokter.index') }}" class="menu-item @yield('menuDokter')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M320 72C253.7 72 200 125.7 200 192C200 258.3 253.7 312 320 312C386.3 312 440 258.3 440 192C440 125.7 386.3 72 320 72zM380 384.8C374.6 384.3 369 384 363.4 384L276.5 384C270.9 384 265.4 384.3 259.9 384.8L259.9 452.3C276.4 459.9 287.9 476.6 287.9 495.9C287.9 522.4 266.4 543.9 239.9 543.9C213.4 543.9 191.9 522.4 191.9 495.9C191.9 476.5 203.4 459.8 219.9 452.3L219.9 393.9C157 417 112 477.6 112 548.6C112 563.7 124.3 576 139.4 576L500.5 576C515.6 576 527.9 563.7 527.9 548.6C527.9 477.6 482.9 417.1 419.9 394L419.9 431.4C443.2 439.6 459.9 461.9 459.9 488L459.9 520C459.9 531 450.9 540 439.9 540C428.9 540 419.9 531 419.9 520L419.9 488C419.9 477 410.9 468 399.9 468C388.9 468 379.9 477 379.9 488L379.9 520C379.9 531 370.9 540 359.9 540C348.9 540 339.9 531 339.9 520L339.9 488C339.9 461.9 356.6 439.7 379.9 431.4L379.9 384.8z" />
                </svg>
                <p>Dokter</p>
            </a>
            <a href="{{ route('asistendokter.index') }}" class="menu-item @yield('menuAsistendokter')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M192 108.9C192 96.2 199.5 84.7 211.2 79.6L307.2 37.6C315.4 34 324.7 34 332.9 37.6L428.9 79.6C440.5 84.7 448 96.2 448 108.9L448 208C448 278.7 390.7 336 320 336C249.3 336 192 278.7 192 208L192 108.9zM400 192L288.4 192L288 192L240 192L240 208C240 252.2 275.8 288 320 288C364.2 288 400 252.2 400 208L400 192zM304 80L304 96L288 96C283.6 96 280 99.6 280 104L280 120C280 124.4 283.6 128 288 128L304 128L304 144C304 148.4 307.6 152 312 152L328 152C332.4 152 336 148.4 336 144L336 128L352 128C356.4 128 360 124.4 360 120L360 104C360 99.6 356.4 96 352 96L336 96L336 80C336 75.6 332.4 72 328 72L312 72C307.6 72 304 75.6 304 80zM238.6 387C232.1 382.1 223.4 380.8 216 384.2C154.6 412.4 111.9 474.4 111.9 546.3C111.9 562.7 125.2 576 141.6 576L498.2 576C514.6 576 527.9 562.7 527.9 546.3C527.9 474.3 485.2 412.3 423.8 384.2C416.4 380.8 407.7 382.1 401.2 387L334.2 437.2C325.7 443.6 313.9 443.6 305.4 437.2L238.4 387z" />
                </svg>
                <p>Asisten Dokter</p>
            </a>
            <a href="{{ route('staffadministrasi.index') }}" class="menu-item @yield('menuStaffadministrasi')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M320 312C253.7 312 200 258.3 200 192C200 125.7 253.7 72 320 72C386.3 72 440 125.7 440 192C440 258.3 386.3 312 320 312zM289.5 368L350.5 368C360.2 368 368 375.8 368 385.5C368 389.7 366.5 393.7 363.8 396.9L336.4 428.9L367.4 544L368 544L402.6 405.5C404.8 396.8 413.7 391.5 422.1 394.7C484 418.3 528 478.3 528 548.5C528 563.6 515.7 575.9 500.6 575.9L139.4 576C124.3 576 112 563.7 112 548.6C112 478.4 156 418.4 217.9 394.8C226.3 391.6 235.2 396.9 237.4 405.6L272 544.1L272.6 544.1L303.6 429L276.2 397C273.5 393.8 272 389.8 272 385.6C272 375.9 279.8 368.1 289.5 368.1z" />
                </svg>
                <p>Staff Administrasi</p>
            </a>
            <a href="{{ route('administrator.index') }}" class="menu-item @yield('menuAdministrator')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M267 48C230.6 48 209.2 106.3 198.7 160L168 160C154.7 160 144 170.7 144 184C144 197.3 154.7 208 168 208L192 208L192 240C192 257 195.3 273.2 201.3 288L192 288L192 288L171.5 288C156.3 288 144 300.3 144 315.5C144 318.5 144.5 321.4 145.4 324.2L174.3 410.8C136.2 443.6 112 492.1 112 546.3C112 562.7 125.3 576 141.7 576L498.3 576C514.7 576 528 562.7 528 546.3C528 492.1 503.8 443.6 465.7 410.9L494.6 324.3C495.5 321.5 496 318.6 496 315.6C496 300.4 483.7 288.1 468.5 288.1L448 288.1L448 288.1L438.7 288.1C444.7 273.3 448 257.1 448 240.1L448 208.1L472 208.1C485.3 208.1 496 197.4 496 184.1C496 170.8 485.3 160.1 472 160.1L441.3 160.1C430.9 106.4 409.4 48.1 373 48.1C363.4 48.1 354 52 345.5 56.3C337.3 60.4 327.1 64.1 320 64.1C312.9 64.1 302.7 60.4 294.5 56.3C286 51.9 276.6 48 267 48zM360.7 532.4L335.9 461.5L363.8 429C366.5 425.8 368 421.8 368 417.6C368 407.9 360.2 400.1 350.5 400.1L289.5 400.1C279.8 400.1 272 407.9 272 417.6C272 421.8 273.5 425.8 276.2 429L304.1 461.5L279.3 532.4L222.3 352L258 352C276.4 362.2 297.5 368 320 368C342.5 368 363.6 362.2 382 352L417.7 352L360.7 532.4zM320 320C285.3 320 255.8 297.9 244.7 267C250.4 270.2 257 272 264 272L276.4 272C292.9 272 307.5 261.4 312.7 245.8C315 238.8 324.9 238.8 327.2 245.8C332.4 261.4 347.1 272 363.5 272L375.9 272C382.9 272 389.5 270.2 395.2 267C384.1 297.9 354.6 320 319.9 320z" />
                </svg>
                <p>Administrator</p>
            </a>
            <a href="{{ route('obat.index') }}" class="menu-item @yield('menuObat')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M128 176C128 149.5 149.5 128 176 128C202.5 128 224 149.5 224 176L224 288L128 288L128 176zM240 432C240 383.3 258.1 338.8 288 305L288 176C288 114.1 237.9 64 176 64C114.1 64 64 114.1 64 176L64 464C64 525.9 114.1 576 176 576C213.3 576 246.3 557.8 266.7 529.7C249.7 501.1 240 467.7 240 432zM304.7 499.4C309.3 508.1 321 509.1 328 502.1L502.1 328C509.1 321 508.1 309.3 499.4 304.7C479.3 294 456.4 288 432 288C352.5 288 288 352.5 288 432C288 456.3 294 479.3 304.7 499.4zM361.9 536C354.9 543 355.9 554.7 364.6 559.3C384.7 570 407.6 576 432 576C511.5 576 576 511.5 576 432C576 407.7 570 384.7 559.3 364.6C554.7 355.9 543 354.9 536 361.9L361.9 536z" />
                </svg>
                <p>Obat</p>
            </a>
            <a href="{{ route('rekammedik.index') }}" class="menu-item @yield('menuRekammedik')">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M64 160C64 124.7 92.7 96 128 96L512 96C547.3 96 576 124.7 576 160L576 480C576 515.3 547.3 544 512 544L128 544C92.7 544 64 515.3 64 480L64 160zM208 272L208 296C208 309.3 218.7 320 232 320L280 320C293.3 320 304 309.3 304 296L304 272C304 245.5 282.5 224 256 224C229.5 224 208 245.5 208 272zM336 272L336 296C336 309.3 346.7 320 360 320L408 320C421.3 320 432 309.3 432 296L432 272C432 245.5 410.5 224 384 224C357.5 224 336 245.5 336 272zM144 240C126.3 240 112 254.3 112 272L112 296C112 309.3 122.7 320 136 320L152 320C165.3 320 176 309.3 176 296L176 272C176 254.3 161.7 240 144 240zM464 272L464 296C464 309.3 474.7 320 488 320L504 320C517.3 320 528 309.3 528 296L528 272C528 254.3 513.7 240 496 240C478.3 240 464 254.3 464 272zM112 400C112 417.7 126.3 432 144 432C161.7 432 176 417.7 176 400L176 384C176 375.2 168.8 368 160 368L128 368C119.2 368 112 375.2 112 384L112 400zM256 448C282.5 448 304 426.5 304 400L304 384C304 375.2 296.8 368 288 368L224 368C215.2 368 208 375.2 208 384L208 400C208 426.5 229.5 448 256 448zM384 448C410.5 448 432 426.5 432 400L432 384C432 375.2 424.8 368 416 368L352 368C343.2 368 336 375.2 336 384L336 400C336 426.5 357.5 448 384 448zM496 432C513.7 432 528 417.7 528 400L528 384C528 375.2 520.8 368 512 368L480 368C471.2 368 464 375.2 464 384L464 400C464 417.7 478.3 432 496 432z" />
                </svg>
                <p>Rekam Medik</p>
            </a>


            <hr class="line">
            <a href="#"
                class="menu-item"
                data-toggle="modal"
                data-target="#profileModal">

                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640">
                    <path d="M192 64C156.7 64 128 92.7 128 128L128 512C128 547.3 156.7 576 192 576L448 576C483.3 576 512 547.3 512 512L512 128C512 92.7 483.3 64 448 64L192 64zM288 416L352 416C396.2 416 432 451.8 432 496C432 504.8 424.8 512 416 512L224 512C215.2 512 208 504.8 208 496C208 451.8 243.8 416 288 416zM264 320C264 289.1 289.1 264 320 264C350.9 264 376 289.1 376 320C376 350.9 350.9 376 320 376C289.1 376 264 350.9 264 320zM280 128L360 128C373.3 128 384 138.7 384 152C384 165.3 373.3 176 360 176L280 176C266.7 176 256 165.3 256 152C256 138.7 266.7 128 280 128z" />
                </svg>

                <p>Profile Saya</p>

            </a>

            <a href="{{ route('logout') }}" class="menu-item">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path
                        d="M569 337C578.4 327.6 578.4 312.4 569 303.1L425 159C418.1 152.1 407.8 150.1 398.8 153.8C389.8 157.5 384 166.3 384 176L384 256L272 256C245.5 256 224 277.5 224 304L224 336C224 362.5 245.5 384 272 384L384 384L384 464C384 473.7 389.8 482.5 398.8 486.2C407.8 489.9 418.1 487.9 425 481L569 337zM224 160C241.7 160 256 145.7 256 128C256 110.3 241.7 96 224 96L160 96C107 96 64 139 64 192L64 448C64 501 107 544 160 544L224 544C241.7 544 256 529.7 256 512C256 494.3 241.7 480 224 480L160 480C142.3 480 128 465.7 128 448L128 192C128 174.3 142.3 160 160 160L224 160z" />
                </svg>
                <p>Logout</p>
            </a>
        </div>
    </div>
    <div class="header">
        <div class="header-left">
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path
                    d="M241 69.7L320 96L399 69.7C410.3 65.9 422 64 433.9 64C494.7 64 544 113.3 544 174.1L544 242.6C544 272 534.5 300.7 516.8 324.2L515.7 325.7C502.8 342.9 494.4 363.1 491.4 384.4L469.7 535.9C466.4 558.9 446.7 576 423.5 576C400.7 576 381.2 559.5 377.5 537L357.3 415.6C354.3 397.4 338.5 384 320 384C301.5 384 285.8 397.4 282.7 415.6L262.5 537C258.7 559.5 239.3 576 216.5 576C193.3 576 173.6 558.9 170.3 535.9L148.6 384.5C145.6 363.2 137.2 343 124.3 325.8L123.2 324.3C105.5 300.7 96 272.1 96 242.7L96 174.2C96 113.3 145.3 64 206.1 64C218 64 229.7 65.9 241 69.7z" />
            </svg>
            <p class="header-ydc">YossyDentalCare</p>
        </div>
        <div class="header-right">
            <div class="profile-img-user">
                <img src="{{ asset('img/foto_profile/' . session('fotoprofile_current')) }}" alt="">
            </div>
            <p class="username-user">{{ session('username_current') }}</p>
            <svg class="icon-dropdown" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path
                    d="M300.3 440.8C312.9 451 331.4 450.3 343.1 438.6L471.1 310.6C480.3 301.4 483 287.7 478 275.7C473 263.7 461.4 256 448.5 256L192.5 256C179.6 256 167.9 263.8 162.9 275.8C157.9 287.8 160.7 301.5 169.9 310.6L297.9 438.6L300.3 440.8z" />
            </svg>
        </div>
    </div>
    <div class="content">
        @section('content')
        <div class="not-found">Oops, content Not Found</div>
        @show
    </div>
    @vite('resources/sass/app.scss')

    @php
    $user = \App\Models\User::find(session('id_current'));
    @endphp

    <!-- Modal Profile -->
    <div class="modal fade"
        id="profileModal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="profileModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-long">

            <div class="modal-content">

                <form action="{{ route('profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Edit Profile Saya
                        </h5>

                        <button type="button"
                            class="close"
                            data-dismiss="modal">

                            <span>&times;</span>

                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="form-row">

                            <div class="form-group col-md-6">

                                <label>No ID</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $user->no_id }}"
                                    readonly>

                            </div>

                            <div class="form-group col-md-6">

                                <label>Foto Profile</label>

                                @if($user->foto_profile)

                                <div class="mb-2">

                                    <img
                                        src="{{ asset('img/foto_profile/'.$user->foto_profile) }}"
                                        width="120"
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
                                    value="{{ $user->username }}"
                                    required>

                            </div>

                            <div class="form-group col-md-6">

                                <label>Password Baru</label>

                                <input
                                    type="password"
                                    class="form-control"
                                    name="password">

                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengganti password.
                                </small>

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">

                                <label>NIK</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="nik"
                                    value="{{ $user->nik }}">

                            </div>

                            <div class="form-group col-md-6">

                                <label>Nama</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="nama"
                                    value="{{ $user->nama }}">

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">

                                <label>Role</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $user->role }}"
                                    readonly>

                            </div>

                            <div class="form-group col-md-6">

                                <label>Status</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $user->status }}"
                                    readonly>

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">

                                <label>Tempat Lahir</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="tempat_lahir"
                                    value="{{ $user->tempat_lahir }}">

                            </div>

                            <div class="form-group col-md-6">

                                <label>Tanggal Lahir</label>

                                <input
                                    type="date"
                                    class="form-control"
                                    name="tgl_lahir"
                                    value="{{ $user->tgl_lahir }}">

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">

                                <label>Jenis Kelamin</label>

                                <select
                                    class="form-control"
                                    name="jenis_kelamin">

                                    <option value="Laki-laki"
                                        {{ $user->jenis_kelamin=='Laki-laki' ? 'selected':'' }}>
                                        Laki-laki
                                    </option>

                                    <option value="Perempuan"
                                        {{ $user->jenis_kelamin=='Perempuan' ? 'selected':'' }}>
                                        Perempuan
                                    </option>

                                </select>

                            </div>

                            <div class="form-group col-md-6">

                                <label>No Handphone</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="no_hp"
                                    value="{{ $user->no_hp }}">

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="form-group col-md-6">

                                <label>Email</label>

                                <input
                                    type="email"
                                    class="form-control"
                                    name="email"
                                    value="{{ $user->email }}">

                            </div>

                            <div class="form-group col-md-6">

                                <label>Alamat</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    name="alamat"
                                    value="{{ $user->alamat }}">

                            </div>

                        </div>

                        <div class="form-group">

                            <label>Catatan</label>

                            <textarea
                                class="form-control"
                                name="catatan"
                                rows="4">{{ $user->catatan }}</textarea>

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

                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</body>

</html>

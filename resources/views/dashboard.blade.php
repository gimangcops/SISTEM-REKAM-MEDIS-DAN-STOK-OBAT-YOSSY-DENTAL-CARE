@extends('layouts.app')
@section('title', 'Dashboard - YDC')
@section('menuDashboard', 'active')
@section('content-title', 'Dashboard')

@section('content')
    <div class="dashboard-content">
        <div class="content-title">
            <hr class="title-line">
            <p class="title-text">@yield('content-title', '')</p>
            <hr class="title-line">
        </div>
        <div class="content-container">
            <div class="box-row">
                <a class="box-item" href="{{ route('pasien.index') }}">
                    <div class="item-left">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M64 96C81.7 96 96 110.3 96 128L96 352L320 352L320 224C320 206.3 334.3 192 352 192L512 192C565 192 608 235 608 288L608 512C608 529.7 593.7 544 576 544C558.3 544 544 529.7 544 512L544 448L96 448L96 512C96 529.7 81.7 544 64 544C46.3 544 32 529.7 32 512L32 128C32 110.3 46.3 96 64 96zM144 256C144 220.7 172.7 192 208 192C243.3 192 272 220.7 272 256C272 291.3 243.3 320 208 320C172.7 320 144 291.3 144 256z" />
                        </svg>
                    </div>
                    <div class="item-right">
                        <p class="item-counter">15</p>
                        <p class="item-title">Pasien</p>
                    </div>
                </a>
                <a class="box-item" href="{{ route('rekammedik.index') }}">
                    <div class="item-left">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M64 160C64 124.7 92.7 96 128 96L512 96C547.3 96 576 124.7 576 160L576 480C576 515.3 547.3 544 512 544L128 544C92.7 544 64 515.3 64 480L64 160zM208 272L208 296C208 309.3 218.7 320 232 320L280 320C293.3 320 304 309.3 304 296L304 272C304 245.5 282.5 224 256 224C229.5 224 208 245.5 208 272zM336 272L336 296C336 309.3 346.7 320 360 320L408 320C421.3 320 432 309.3 432 296L432 272C432 245.5 410.5 224 384 224C357.5 224 336 245.5 336 272zM144 240C126.3 240 112 254.3 112 272L112 296C112 309.3 122.7 320 136 320L152 320C165.3 320 176 309.3 176 296L176 272C176 254.3 161.7 240 144 240zM464 272L464 296C464 309.3 474.7 320 488 320L504 320C517.3 320 528 309.3 528 296L528 272C528 254.3 513.7 240 496 240C478.3 240 464 254.3 464 272zM112 400C112 417.7 126.3 432 144 432C161.7 432 176 417.7 176 400L176 384C176 375.2 168.8 368 160 368L128 368C119.2 368 112 375.2 112 384L112 400zM256 448C282.5 448 304 426.5 304 400L304 384C304 375.2 296.8 368 288 368L224 368C215.2 368 208 375.2 208 384L208 400C208 426.5 229.5 448 256 448zM384 448C410.5 448 432 426.5 432 400L432 384C432 375.2 424.8 368 416 368L352 368C343.2 368 336 375.2 336 384L336 400C336 426.5 357.5 448 384 448zM496 432C513.7 432 528 417.7 528 400L528 384C528 375.2 520.8 368 512 368L480 368C471.2 368 464 375.2 464 384L464 400C464 417.7 478.3 432 496 432z" />
                        </svg>
                    </div>
                    <div class="item-right">
                        <p class="item-counter">30</p>
                        <p class="item-title">Rekam Medik</p>
                    </div>
                </a>
            </div>
            <div class="box-row">
                <a class="box-item" href="{{ route('dokter.index') }}">
                    <div class="item-left">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M320 72C253.7 72 200 125.7 200 192C200 258.3 253.7 312 320 312C386.3 312 440 258.3 440 192C440 125.7 386.3 72 320 72zM380 384.8C374.6 384.3 369 384 363.4 384L276.5 384C270.9 384 265.4 384.3 259.9 384.8L259.9 452.3C276.4 459.9 287.9 476.6 287.9 495.9C287.9 522.4 266.4 543.9 239.9 543.9C213.4 543.9 191.9 522.4 191.9 495.9C191.9 476.5 203.4 459.8 219.9 452.3L219.9 393.9C157 417 112 477.6 112 548.6C112 563.7 124.3 576 139.4 576L500.5 576C515.6 576 527.9 563.7 527.9 548.6C527.9 477.6 482.9 417.1 419.9 394L419.9 431.4C443.2 439.6 459.9 461.9 459.9 488L459.9 520C459.9 531 450.9 540 439.9 540C428.9 540 419.9 531 419.9 520L419.9 488C419.9 477 410.9 468 399.9 468C388.9 468 379.9 477 379.9 488L379.9 520C379.9 531 370.9 540 359.9 540C348.9 540 339.9 531 339.9 520L339.9 488C339.9 461.9 356.6 439.7 379.9 431.4L379.9 384.8z" />
                        </svg>
                    </div>
                    <div class="item-right">
                        <p class="item-counter">3</p>
                        <p class="item-title">Dokter</p>
                    </div>
                </a>
                <a class="box-item" href="{{ route('asistendokter.index') }}">
                    <div class="item-left">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M192 108.9C192 96.2 199.5 84.7 211.2 79.6L307.2 37.6C315.4 34 324.7 34 332.9 37.6L428.9 79.6C440.5 84.7 448 96.2 448 108.9L448 208C448 278.7 390.7 336 320 336C249.3 336 192 278.7 192 208L192 108.9zM400 192L288.4 192L288 192L240 192L240 208C240 252.2 275.8 288 320 288C364.2 288 400 252.2 400 208L400 192zM304 80L304 96L288 96C283.6 96 280 99.6 280 104L280 120C280 124.4 283.6 128 288 128L304 128L304 144C304 148.4 307.6 152 312 152L328 152C332.4 152 336 148.4 336 144L336 128L352 128C356.4 128 360 124.4 360 120L360 104C360 99.6 356.4 96 352 96L336 96L336 80C336 75.6 332.4 72 328 72L312 72C307.6 72 304 75.6 304 80zM238.6 387C232.1 382.1 223.4 380.8 216 384.2C154.6 412.4 111.9 474.4 111.9 546.3C111.9 562.7 125.2 576 141.6 576L498.2 576C514.6 576 527.9 562.7 527.9 546.3C527.9 474.3 485.2 412.3 423.8 384.2C416.4 380.8 407.7 382.1 401.2 387L334.2 437.2C325.7 443.6 313.9 443.6 305.4 437.2L238.4 387z" />
                        </svg>
                    </div>
                    <div class="item-right">
                        <p class="item-counter">9</p>
                        <p class="item-title">Asisten Dokter</p>
                    </div>
                </a>
                <a class="box-item" href="{{ route('staffadministrasi.index') }}">
                    <div class="item-left">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M320 312C253.7 312 200 258.3 200 192C200 125.7 253.7 72 320 72C386.3 72 440 125.7 440 192C440 258.3 386.3 312 320 312zM289.5 368L350.5 368C360.2 368 368 375.8 368 385.5C368 389.7 366.5 393.7 363.8 396.9L336.4 428.9L367.4 544L368 544L402.6 405.5C404.8 396.8 413.7 391.5 422.1 394.7C484 418.3 528 478.3 528 548.5C528 563.6 515.7 575.9 500.6 575.9L139.4 576C124.3 576 112 563.7 112 548.6C112 478.4 156 418.4 217.9 394.8C226.3 391.6 235.2 396.9 237.4 405.6L272 544.1L272.6 544.1L303.6 429L276.2 397C273.5 393.8 272 389.8 272 385.6C272 375.9 279.8 368.1 289.5 368.1z" />
                        </svg>
                    </div>
                    <div class="item-right">
                        <p class="item-counter">5</p>
                        <p class="item-title">Staff Administrasi</p>
                    </div>
                </a>
                <a class="box-item" href="{{ route('administrator.index') }}">
                    <div class="item-left">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M267 48C230.6 48 209.2 106.3 198.7 160L168 160C154.7 160 144 170.7 144 184C144 197.3 154.7 208 168 208L192 208L192 240C192 257 195.3 273.2 201.3 288L192 288L192 288L171.5 288C156.3 288 144 300.3 144 315.5C144 318.5 144.5 321.4 145.4 324.2L174.3 410.8C136.2 443.6 112 492.1 112 546.3C112 562.7 125.3 576 141.7 576L498.3 576C514.7 576 528 562.7 528 546.3C528 492.1 503.8 443.6 465.7 410.9L494.6 324.3C495.5 321.5 496 318.6 496 315.6C496 300.4 483.7 288.1 468.5 288.1L448 288.1L448 288.1L438.7 288.1C444.7 273.3 448 257.1 448 240.1L448 208.1L472 208.1C485.3 208.1 496 197.4 496 184.1C496 170.8 485.3 160.1 472 160.1L441.3 160.1C430.9 106.4 409.4 48.1 373 48.1C363.4 48.1 354 52 345.5 56.3C337.3 60.4 327.1 64.1 320 64.1C312.9 64.1 302.7 60.4 294.5 56.3C286 51.9 276.6 48 267 48zM360.7 532.4L335.9 461.5L363.8 429C366.5 425.8 368 421.8 368 417.6C368 407.9 360.2 400.1 350.5 400.1L289.5 400.1C279.8 400.1 272 407.9 272 417.6C272 421.8 273.5 425.8 276.2 429L304.1 461.5L279.3 532.4L222.3 352L258 352C276.4 362.2 297.5 368 320 368C342.5 368 363.6 362.2 382 352L417.7 352L360.7 532.4zM320 320C285.3 320 255.8 297.9 244.7 267C250.4 270.2 257 272 264 272L276.4 272C292.9 272 307.5 261.4 312.7 245.8C315 238.8 324.9 238.8 327.2 245.8C332.4 261.4 347.1 272 363.5 272L375.9 272C382.9 272 389.5 270.2 395.2 267C384.1 297.9 354.6 320 319.9 320z" />
                        </svg>
                    </div>
                    <div class="item-right">
                        <p class="item-counter">2</p>
                        <p class="item-title">Administrator Sistem</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection

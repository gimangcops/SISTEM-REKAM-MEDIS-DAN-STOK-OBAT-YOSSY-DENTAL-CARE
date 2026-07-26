<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Yossy Dental Care</title>
    @vite('resources/sass/style-login.scss')
</head>

<body class="login-body">
    <div class="container-down">
        <form action="{{ route('prosesLogin') }}" method="POST" class="container-up">
            @csrf
            <div class="login-header">
                <img class="header-logo" src="{{ asset('img/logo-ydc.png') }}" alt="">
                {{-- <p class="header-text">YossyDentalCare</p> --}}
            </div>
            @if (session()->has('pesan'))
            <div class="alert">{{ session()->get('pesan') }}</div>
            @endif
            <div action="{{ route('prosesLogin') }}" method="POST" class="login-form">
                <div class="input-div">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path
                            d="M320 312C386.3 312 440 258.3 440 192C440 125.7 386.3 72 320 72C253.7 72 200 125.7 200 192C200 258.3 253.7 312 320 312zM290.3 368C191.8 368 112 447.8 112 546.3C112 562.7 125.3 576 141.7 576L498.3 576C514.7 576 528 562.7 528 546.3C528 447.8 448.2 368 349.7 368L290.3 368z" />
                    </svg>
                    <input class="input-invisible" type="text" name="username" placeholder="Username" type="text">
                </div>
                <div class="input-div">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path
                            d="M256 160L256 224L384 224L384 160C384 124.7 355.3 96 320 96C284.7 96 256 124.7 256 160zM192 224L192 160C192 89.3 249.3 32 320 32C390.7 32 448 89.3 448 160L448 224C483.3 224 512 252.7 512 288L512 512C512 547.3 483.3 576 448 576L192 576C156.7 576 128 547.3 128 512L128 288C128 252.7 156.7 224 192 224z" />
                    </svg>
                    <input class="input-invisible" type="password" name="password" placeholder="Password"
                        type="text">
                </div>
            </div>
            <div class="login-text">
                <p class="text-notice">Login for <span>Yossy Dental Care staff only.</span></p>
                <p class="text-help">Contact admin for login issues</p>
            </div>
            <button type="submit" class="login-button">
                Login
            </button>
            </>
    </div>
    @vite('resources/sass/app.scss')
</body>

</html>
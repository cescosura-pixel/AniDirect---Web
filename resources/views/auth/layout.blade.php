<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0e4037">
    <title>@yield('title') · AniDirect</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth">

<section class="auth-art">
    <a class="brand" href="{{ route('login') }}">
        <span class="brand-mark">A</span>
        <span class="brand-name">AniDirect</span>
    </a>

    <p class="eyebrow">ROOTED IN COMMUNITY. CONNECTED BY TRUST.</p>

    <h2>Local harvests.<br>Stronger communities.</h2>

    <p class="muted" style="color:#c0d8d0;max-width:360px;font-size:12px">
        A trusted digital bridge connecting local agricultural cooperatives with institutional buyers.
    </p>

    <div class="art">
        <img src="{{ asset('images/logi-in.jpg') }}" alt="Farmers harvesting in the rice terraces">
    </div>

    <div style="font-size:9px;color:#a7c7bb;letter-spacing:.08em;position:relative;z-index:1">
        DIRECT AGRICULTURAL PROCUREMENT PLATFORM
    </div>
</section>

<section class="auth-form">
    <div class="auth-box">
        @yield('form')
    </div>
</section>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
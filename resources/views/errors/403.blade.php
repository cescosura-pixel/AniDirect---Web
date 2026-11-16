<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Access Denied · AniDirect</title>
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f4f7f5;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:#102d39}
        .box{max-width:460px;margin:24px;padding:40px 36px;background:#fff;border-radius:14px;box-shadow:0 8px 30px rgba(16,45,57,.10);text-align:center}
        .code{font-size:64px;font-weight:800;color:#b42318;line-height:1}
        h1{font-size:22px;margin:12px 0 8px}
        p{color:#4b6470;font-size:14px;line-height:1.6;margin:0 0 22px}
        a{display:inline-block;background:#0e4037;color:#fff;text-decoration:none;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:600}
    </style>
</head>
<body>
    <div class="box">
        <div class="code">403</div>
        <h1>Access denied</h1>
        <p>{{ $exception->getMessage() ?: 'You do not have permission to access this page or action.' }}</p>
        @auth
            <a href="{{ route(auth()->user()->dashboardRoute()) }}">Back to my dashboard</a>
        @else
            <a href="{{ route('login') }}">Go to sign in</a>
        @endauth
    </div>
</body>
</html>

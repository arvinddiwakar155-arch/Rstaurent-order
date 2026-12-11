<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restaurant') - Restaurant Order</title>
    <style>
        *{box-sizing:border-box}
        body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;margin:0;background:#f5f5f7;color:#222}
        .wrap{max-width:760px;margin:0 auto;padding:14px 14px 110px}
        .wrap.wide{max-width:1000px}
        .card{background:#fff;border-radius:12px;padding:14px;margin-bottom:12px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
        h1,h2,h3{margin:.2em 0 .5em}
        .row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #eee}
        .row:last-child{border-bottom:0}
        .muted{color:#777;font-size:.9em}
        .badge{display:inline-block;padding:2px 8px;border-radius:99px;font-size:.78em;background:#e8e8ee}
        .badge.red{background:#fde2e2;color:#b00020}
        .badge.green{background:#dff5e1;color:#1b6e2b}
        .badge.orange{background:#fff0d6;color:#9a5b00}
        .btn{display:inline-block;border:0;border-radius:8px;padding:10px 16px;background:#e4572e;color:#fff;font-size:1em;cursor:pointer;text-decoration:none}
        .btn.gray{background:#666}.btn.green{background:#1b8a3a}.btn.small{padding:5px 10px;font-size:.85em}
        input[type=number],input[type=text],input[type=password],select,textarea{padding:9px;border:1px solid #ccc;border-radius:8px;font-size:1em;width:100%}
        input.qty{width:70px;text-align:center}
        .alert{padding:10px 12px;border-radius:8px;margin-bottom:12px}
        .alert.ok{background:#dff5e1;color:#1b6e2b}.alert.err{background:#fde2e2;color:#b00020}
        .bar{position:fixed;left:0;right:0;bottom:0;background:#fff;border-top:1px solid #ddd;padding:10px 14px;display:flex;justify-content:space-between;align-items:center}
        nav{background:#222;padding:10px 14px;display:flex;gap:14px;flex-wrap:wrap;align-items:center}
        nav a,nav button{color:#fff;text-decoration:none;background:none;border:0;font-size:1em;cursor:pointer}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:8px;border-bottom:1px solid #eee}
        .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px}
        .stars label{font-size:1.6em;cursor:pointer;margin-right:6px}
    </style>
    @stack('head')
</head>
<body>
@yield('nav')
<div class="wrap @yield('wrapclass')">
    @if(session('ok'))<div class="alert ok">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="alert err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</div>
@yield('footer')
</body>
</html>

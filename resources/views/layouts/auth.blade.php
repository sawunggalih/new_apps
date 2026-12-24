<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') · {{ config('app.name', 'Laravel') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f3f6fb;
            font-synthesis: none;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 32px 16px;
            background: radial-gradient(ellipse at top, #e4edff 0, #f3f6fb 54%);
        }
        .card {
            width: min(100%, 440px);
            padding: 40px;
            border: 1px solid #e6eaf1;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 24px 70px rgb(34 54 88 / 10%);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            color: #263d75;
            font-size: 14px;
            font-weight: 750;
            letter-spacing: .02em;
        }
        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 11px;
            background: #3659a8;
            color: #fff;
            font-size: 17px;
        }
        h1 { margin: 0; font-size: 28px; letter-spacing: -.035em; }
        .description { margin: 9px 0 26px; color: #68748a; font-size: 14px; line-height: 1.6; }
        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 7px; color: #303b50; font-size: 13px; font-weight: 650; }
        input[type="email"], input[type="password"] {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #d8deea;
            border-radius: 9px;
            outline: none;
            color: #172033;
            font: inherit;
            font-size: 14px;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus { border-color: #5276c4; box-shadow: 0 0 0 3px rgb(82 118 196 / 15%); }
        .row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .remember { display: flex; align-items: center; gap: 8px; color: #59667b; font-size: 13px; }
        .remember input { accent-color: #3659a8; }
        a { color: #3158a7; font-size: 13px; font-weight: 650; text-decoration: none; }
        a:hover { text-decoration: underline; }
        button {
            width: 100%;
            min-height: 46px;
            margin-top: 8px;
            border: 0;
            border-radius: 9px;
            background: #3659a8;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
        }
        button:hover { background: #294989; }
        .alert { margin-bottom: 20px; padding: 12px 14px; border-radius: 9px; font-size: 13px; line-height: 1.5; }
        .alert-status { border: 1px solid #b9e8d1; background: #effbf5; color: #17613c; }
        .field-error { margin: 7px 0 0; color: #b42318; font-size: 12px; }
        .footer { margin: 22px 0 0; color: #788399; font-size: 12px; line-height: 1.6; text-align: center; }
        .footer a { font-size: inherit; }
        @media (max-width: 480px) { .card { padding: 30px 24px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <span class="brand-mark" aria-hidden="true">L</span>
            <span>{{ config('app.name', 'Laravel') }}</span>
        </div>

        <h1>@yield('heading')</h1>
        <p class="description">@yield('description')</p>

        @if (session('status'))
            <div class="alert alert-status" role="status">{{ session('status') }}</div>
        @endif

        @yield('content')
        @hasSection('footer')
            <p class="footer">@yield('footer')</p>
        @endif
    </main>
</body>
</html>

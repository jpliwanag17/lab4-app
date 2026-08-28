<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Mini-Site')</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f3f4f6; color: #1f2937; }
        .container { max-width: 700px; margin: 0 auto; padding: 0 1rem; }
        .card { background: white; border: 1px solid #e5e7eb; border-radius: 6px; padding: 1rem; margin-bottom: 1rem; }
        .btn { display: inline-block; background: #2563eb; color: white; padding: 0.4rem 0.8rem; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; }
    </style>
</head>
<body>
    @include('partials.nav')

    <main class="container">
        @yield('content')
    </main>
</body>
</html>
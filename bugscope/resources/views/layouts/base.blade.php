<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Visão geral') · BugScope</title>
    <link rel="icon" href="/mark.svg">
    <link rel="stylesheet" href="/lib/bootstrap.min.css">
    <link rel="stylesheet" href="/lib/icons.css">
    <link rel="stylesheet" href="/app.css?v={{ filemtime(public_path('app.css')) }}">
    <script defer src="/lib/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script defer src="/app.js?v={{ filemtime(public_path('app.js')) }}"></script>
</head>
<body>
@yield('body')
</body>
</html>

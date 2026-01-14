<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
    @vite('resources/js/admin/app.js')

    <title>@yield('title', 'KOYO anagement')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="h-screen w-screen overflow-hidden">
    <div id="app"
        class="h-full"
        data-user='@json(Auth::user())'
        >
    </div>
</body>
</html>

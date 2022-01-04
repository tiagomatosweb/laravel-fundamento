<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
    >
    <meta
        http-equiv="X-UA-Compatible"
        content="ie=edge"
    >
    @stack('css')
    <title>@yield('title', 'Laravel App')</title>
</head>
<body>
    @section('sidebar')
        <ul>
            <li>Menu principal 1</li>
            <li>Menu principal 2</li>
            <li>Menu principal 3</li>
        </ul>
    @show

    <br><br>

    @yield('content')
    @stack('scripts')
</body>
</html>

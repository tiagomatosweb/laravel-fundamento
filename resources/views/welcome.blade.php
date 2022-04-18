<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>
        <link
            rel="stylesheet"
            href="{{ mix('/css/app.css') }}"
        >
    </head>
    <body class="antialiased">
        <h1 class="text-sm">Hello World</h1>
        <p class="text-5xl text-yellow-400">Hello world</p>

        <p>test</p>
        <p>test2</p>
        <p>test3</p>

        <div id="app">
            @{{ count }}
        </div>

        <script src="{{ mix('/js/app.js') }}"></script>
    </body>
</html>

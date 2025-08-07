<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
         @viteReactRefresh
    @vite(['resources/js/gameboard-app.jsx'])
    <title>Spielbrett</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>
        <div id="gameboard"></div>
    </body>
</html>

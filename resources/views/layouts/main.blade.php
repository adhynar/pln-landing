<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body>
    <div id="container" class="w-full min-h-screen bg-white-200">
        @yield('container')
    </div>
  </body>
</html>
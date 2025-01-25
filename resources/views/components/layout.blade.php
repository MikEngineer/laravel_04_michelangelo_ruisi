<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    <title>Laravel 04</title>
  </head>
  <body>


    {{$slot}}


    @vite('resources/js/app.js')
  </body>
</html>
<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>لوحة المدرسة الذكية</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/js/main.jsx')
  </head>
  <body class="bg-gray-50 text-gray-900">
    <div id="root"></div>
  </body>
</html>

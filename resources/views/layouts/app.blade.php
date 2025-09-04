<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My App')</title>
    @vite('resources/js/app.js')
</head>
<body>
<div class="container">
    @yield('content')
</div>
</body>
</html>

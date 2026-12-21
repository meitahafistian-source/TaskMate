<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Capstone')</title>
</head>
<body>
    @include('partials.navbar') 
 
    <main style = "padding: 20px; min-height: 80vh;">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
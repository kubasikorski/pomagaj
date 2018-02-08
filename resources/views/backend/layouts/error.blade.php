<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }} - @yield('title')</title>

    <link href="{{ mix('backend/css/error.css') }}" rel="stylesheet">

    <script>
        window.app = @json([
            'csrfToken' => csrf_token(),
            'locale'    => app()->getLocale(),
        ]);
    </script>
</head>
<body>

<div class="container">
    <div class="content">
        @yield('content')
    </div>

    <footer>
        &copy; 2016 - {{ date('Y') }}
        <a href="http://rdev.pl">
            <img src="{{ asset('backend/images/logo-rdev.png') }}" alt="Rdev">
        </a>
        <span>
            powered by
            <img src="{{ asset('backend/images/logo-mms.png') }}" alt="MMS">
        </span>
    </footer>
</div>

</body>
</html>
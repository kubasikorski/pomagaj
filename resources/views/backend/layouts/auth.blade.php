<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MMS') }}</title>

    <link href="{{ mix('backend/css/app.css') }}" rel="stylesheet">

    <script>
        window.app = @json([
            'csrfToken' => csrf_token(),
            'locale'    => app()->getLocale(),
        ]);
    </script>
</head>
<body id="auth">

<div class="container" id="app">
    <div class="row">
        <div class="col-xs-10 col-sm-6 col-md-4 col-lg-4 center-block">
            @yield('content')
        </div>
    </div>
</div>

<script src="{{ mix('backend/js/app.js') }}"></script>
</body>
</html>
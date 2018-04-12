<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MMS') }}</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/css/bootstrap.min.css"
          integrity="sha384-Zug+QiDoJOrZ5t4lssLdxGhVrurbmBWopoEl+M6BdEfwnCJZtKxi1KgxUyJq13dy" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Lato:400,400i,900,900i&amp;subset=latin-ext" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.9/css/all.css"
          integrity="sha384-5SOiIsAziJl6AWe0HWRKTXlfcSHKmYV4RBF18PPJ173Kzn7jzMyFuTtk8JA7QQG1" crossorigin="anonymous">
    <link href="{{ mix('frontend/css/styles.css') }}" rel="stylesheet">
    <script>
        window.app = @json([
            'csrfToken' => csrf_token(),
            'locale'    => app()->getLocale(),
        ]);
    </script>
    @yield('css')
</head>
<body>
<header>
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-12"><a class="logos" href="{{ route('frontend.home', $lang) }}"><img
                            src="{{ asset('frontend/images/logo_fdpomagaj.png') }}"
                            alt="Fundacja Dzieciom Pomagaj - logo"><img
                            src="{{ asset('frontend/images/logo_certecza.png') }}"
                            alt="Centrum Edukacyjno-Rehabilitacyjne Tęcza - logo"></a></div>
            <div class="col-lg-7 col-md-12 d-xs-none">
                <div class="header_ad d-none d-sm-block"></div>
            </div>
        </div>
    </div>
</header>
<nav>
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="navbar navbar-expand-lg navbar-light">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainnav">Nawigacja<span
                                class="navbar-toggler-icon"></span></button>
                    @include('frontend.partials.topmenu',['content_nav'=>$content_nav])
                </div>
            </div>
        </div>
    </div>
</nav>
@yield('content')
<footer>
    <div class="container">
        <div class="footer">
            <div class="row justify-content-between">
                <div class="col-md-auto mr-auto">
                    <div class="row">
                        <div class="col">Fundacja Dzieciom “POMAGAJ<br>
                            REGON 300622152<br>
                            KRS 0000285433<br>
                            NIP 6182065303</div>
                        <div class="col">Centrum Rehabilitacji Dziecięcej sp. z o.o.<br>
                            REGON 302079574<br>
                            KRS 0000421694<br>
                            NIP 9680972177</div>

                    </div>
                </div>
                <div class="col-md-auto">
                    Projekt i realizacja © 2018<br>
                    Backend: <a href="http://cubedev.pl" target="_blank">CUBEdev.pl</a><br>UI|X: <a
                            href="http://niesamowity.pl" target="_blank">niesamowity.pl</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/js/bootstrap.min.js"
        integrity="sha384-a5N7Y/aK3qNeh15eJKGWxsqtnX/wWdSZSKp+81YjTmS15nvnvxKHuzaWwXHDli+4"
        crossorigin="anonymous"></script>
<script src="{{ mix('frontend/js/app.js') }}"></script>
@yield('js')
</body>
</html>
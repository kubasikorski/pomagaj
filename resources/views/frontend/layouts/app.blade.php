<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow" />
    <meta name="keywords" content="CER Tecza, Pomagaj" />
    <meta name="description" content="Fundacja Dzieciom Pomagaj - przekaż 1 % podatku" />
    <title>Fundacja Dzieciom Pomagaj - przekaż 1 % podatku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Lato:400,400i,900,900i&amp;subset=latin-ext" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.9/css/all.css"
          integrity="sha384-5SOiIsAziJl6AWe0HWRKTXlfcSHKmYV4RBF18PPJ173Kzn7jzMyFuTtk8JA7QQG1" crossorigin="anonymous">
    <link href="{{ mix('frontend/css/styles.css') }}" rel="stylesheet">
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119871045-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-119871045-1');
    </script>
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
            <div class="col-lg-7 col-md-12 d-none d-lg-block d-xl-block">
                @if(isset($top) && $top->get('top_banner_image')->file)
                    <a href="{{$top->get('top_banner_url')->value}}"><img class="topbanner img-fluid" src="{{ route('imagecache', ['optimize',$top->get('top_banner_image')->file->file_name]) }}"></a>
                @endif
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
<div id="app">
    @yield('content')
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Recipient:</label>
            <input type="text" class="form-control" id="recipient-name">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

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
                    Projekt i realizacja © 2018 - 2022<br>
                    Backend: <a href="http://cubedev.pl" target="_blank">CUBEdev.pl</a><br>UI|X: <a
                            href="http://niesamowity.pl" target="_blank">niesamowity.pl</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="{{ mix('frontend/js/app.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.min.js" integrity="sha384-VHvPCCyXqtD5DqJeNxl2dtTyhF78xXNXdkwX1CZeRusQfRKp+tA7hAShOK/B/fQ2" crossorigin="anonymous"></script>
@yield('js')
</body>
</html>
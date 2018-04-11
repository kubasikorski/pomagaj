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
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/css/bootstrap.min.css" integrity="sha384-Zug+QiDoJOrZ5t4lssLdxGhVrurbmBWopoEl+M6BdEfwnCJZtKxi1KgxUyJq13dy" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Lato:400,400i,900,900i&amp;subset=latin-ext" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.9/css/all.css" integrity="sha384-5SOiIsAziJl6AWe0HWRKTXlfcSHKmYV4RBF18PPJ173Kzn7jzMyFuTtk8JA7QQG1" crossorigin="anonymous">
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
            <div class="col-lg-5 col-md-12"><a class="logos" href="{{ route('frontend.home', $lang) }}"><img src="{{ asset('frontend/images/logo_fdpomagaj.png') }}" alt="Fundacja Dzieciom Pomagaj - logo"><img src="{{ asset('frontend/images/logo_certecza.png') }}" alt="Centrum Edukacyjno-Rehabilitacyjne Tęcza - logo"></a></div>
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
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainnav">Nawigacja<span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="mainnav">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-toggle="dropdown">Fundacja <strong>Dzieciom Pomagaj</strong></a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown"><a class="dropdown-item" href="#">Pozycja podmenu A</a><a class="dropdown-item" href="#">Pozycja podmenu B</a><a class="dropdown-item" href="#">Pozycja podmenu C</a></div>
                            </li>
                            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-toggle="dropdown">CER <strong>Tęcza</strong></a>
                                <div class="dropdown-menu"><a class="dropdown-item" href="#">Pozycja podmenu A</a><a class="dropdown-item" href="#">Pozycja podmenu B</a><a class="dropdown-item" href="#">Pozycja podmenu C</a></div>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#">Aktualności</a></li>
                            <li class="nav-item"><a class="nav-link" href="#">Galerie</a></li>
                            <li class="nav-item"><a class="nav-link" href="#">Dodatkowe menu</a></li>
                            <li class="nav-item last"><a class="nav-link" href="#">Kontakt</a></li>
                            <li class="nav-item login"><a class="nav-link" href="#">Logowanie</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<div id="sliderspace">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div id="slider">
                    <div class="slide container" style="background-image:url(http://via.placeholder.com/1600x900)">
                        <div class="over row"><a class="title col-md-auto mr-auto" href="">Lorem ipsum dolor sit amet, consectetur adipisicing elit!</a><span class="col-md-auto"><a href=""><i class="fa fa-arrow-left"></i></a> &nbsp; <a href=""><i class="fa fa-arrow-right"></i></a></span></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <ul id="worthseeing">
                    <li class="bg-col-1"><a href="#">Lorem ipsum dolor sit amet.</a></li>
                    <li class="bg-col-2"><a href="#">Lorem ipsum dolor sit amet.</a></li>
                    <li class="bg-col-3"><a href="#">Lorem ipsum dolor sit amet.</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div id="newslist">
    <div class="heading container">
        <h2>Aktualności<a href=""><span>Więcej? Przejdź do archiwum &nbsp; </span><i class="fa fa-list"></i></a></h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                    <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis dolorum, illum expedita nulla atque et ex saepe porro tenetur, tempore beatae blanditiis neque optio, voluptas consequuntur quo ea rem explicabo. <a href="#">Więcej &raquo;</a></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge fundacja">FD Pomagaj</span></div>
                    <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Eos fugit et quod maxime. Excepturi ipsam obcaecati iste dolorum et assumenda tenetur, unde magnam vero ex fugiat beatae quaerat quidem animi accusamus laboriosam error. Similique molestias quasi, nostrum consequatur. Quae, temporibus? <a href="#">Więcej &raquo;</a></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                    <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis dolorum, illum expedita nulla atque et ex saepe porro tenetur, tempore beatae blanditiis neque optio, voluptas consequuntur quo ea rem explicabo. <a href="#">Więcej &raquo;</a></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                    <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis dolorum, illum expedita nulla atque et ex saepe porro tenetur, tempore beatae blanditiis neque optio, voluptas consequuntur quo ea rem explicabo. <a href="#">Więcej &raquo;</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="gallerylist">
    <div class="heading container">
        <h2>Galerie<a href=""><span>Więcej? Przejdź do archiwum &nbsp; </span><i class="fa fa-image"></i></a></h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="listitem">
                    <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                    <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                    <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                </div>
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
                        <div class="col">Fundacja Dzieciom Pomagaj<br>Wolica, ul. Radosna 1<br>62-872 Godziesze</div>
                        <div class="col">Tel.: 62 597 60 27<br>Tel. kom. : 508 902 787<br>Fax.:62 597 60 28</div>
                        <div class="col">KRS: 0000285433<br>REGON: 300622152<br>NIP: 6182065303</div>
                    </div>
                </div>
                <div class="col-md-auto">
                    Projekt i realizacja © 2018<br>
                    Backend: <a href="http://cubedev.pl" target="_blank">CUBEdev.pl</a><br>UI|X: <a href="http://niesamowity.pl" target="_blank">niesamowity.pl</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.3/js/bootstrap.min.js" integrity="sha384-a5N7Y/aK3qNeh15eJKGWxsqtnX/wWdSZSKp+81YjTmS15nvnvxKHuzaWwXHDli+4" crossorigin="anonymous"></script>
<script src="{{ mix('frontend/js/app.js') }}"></script>
@yield('js')
</body>
</html>
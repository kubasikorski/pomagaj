<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MMS') }}</title>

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

<nav class="navbar navbar-default navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#menu" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="{{ route('frontend.home', $lang) }}">{{ config('app.name', 'MMS') }}</a>
        </div>

        
        <div class="collapse navbar-collapse" id="menu">
            <ul class="nav navbar-nav navbar-left">
                @foreach($content_nav as $node)
                    @if ($node->children->isNotEmpty())
                        <li class="dropdown{!! is_active_url($node->url->url, ' active') !!}">
                            <a href="{{ url($node->url->url) }}">{{ $node->title }} <span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                @foreach($node->children as $child)
                                    <li{!! is_active_url($child->url->url) !!}><a href="{{ url($child->url->url) }}">{{ $child->title }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li{!! is_active_url($node->url->url) !!}>
                            <a href="{{ url($node->url->url) }}">{{ $node->title }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
            <ul class="nav navbar-nav navbar-right">
                @guest
                    <li{!! is_active_route('frontend.login') !!}><a href="{{ route('frontend.login', $lang) }}">@lang('auth.login_title')</a></li>
                @else
                    <li class="dropdown">
                        <a href="#">{{\Auth::user()->name}} <span class="caret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('frontend.parent-area.index', $lang) }}">Panel rodzica</a></li>
                            <li><a href="{{ route('frontend.logout', $lang) }}">@lang('auth.logout')</a></li>
                        </ul>
                    </li>
                @endguest
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">{{ strtoupper($lang) }} <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        @foreach($locales as $locale_item)
                            <li><a href="{{ url($locale_item['code']) }}">{{ strtoupper($locale_item['code']) }}</a></li>
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>
        
    </div>
</nav>

<div id="app" class="container">
    @yield('content')
</div>

<nav class="navbar navbar-default navbar-fixed-bottom">
    <div class="container">
        <p class="navbar-text">
            &copy; 2018
            <a href="http://cubedev.pl">
                cubedev.pl
            </a>
        </p>
        <p class="navbar-text navbar-right">
            powered by
            GetLurid.com
        </p>
    </div>
</nav>


<script src="{{ mix('frontend/js/app.js') }}"></script>
@yield('js')

</body>
</html>
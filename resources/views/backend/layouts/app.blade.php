<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MMS') }}</title>

    <link href="{{ mix('backend/css/plugins.css') }}" rel="stylesheet">
    <link href="{{ mix('backend/css/app.css') }}" rel="stylesheet">

    <script>
        window.app = @json([
            'csrfToken' => csrf_token(),
            'locale'    => app()->getLocale(),
        ]);
    </script>
    @yield('css')
</head>
<body>

@include('backend.partials.navbar')

@include('backend.partials.sidebar')

<main id="app" v-cloak>
    <div class="page-title">
        <div class="row">
            <div class="col-xs-6">
                <h3>@yield('title')</h3>
            </div>
            @component('backend.components.buttons')
                @yield('buttons')
            @endcomponent
        </div>
    </div>

    <div class="container-fluid" id="content">
        @foreach (Alert::get() as $alert)
            <div class="alert alert-{{ $alert->class }}">
                {{ gt($alert->message) }}
            </div>
        @endforeach

        @yield('content')
    </div>

    @if(Module::find('filemanager') && Module::find('filemanager')->active())
        @include('filemanager::modal')
    @endif
</main>

<div class="modal fade" id="confirm-delete-modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">@gt('Potwierdź usuwanie')</h4>
            </div>
            <div class="modal-body">
                <p>@gt('Czy na pewno chesz usunąć?')</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">@gt('Anuluj')</button>
                <button type="button" class="btn btn-danger" id="confirm-delete-confirm">@gt('Usuń')</button>
            </div>
        </div>
    </div>
</div>

<footer>
    &copy; 2016 - {{ date('Y') }}
    <a href="http://rdev.pl">
        <img src="{{ asset('backend/images/logo-rdev.png') }}" alt="Rdev">
    </a>
    <span class="pull-right">
        powered by
        <img src="{{ asset('backend/images/logo-mms.png') }}" alt="MMS">
    </span>
</footer>

<script src="{{ mix('backend/js/app.js') }}"></script>
@yield('js')

</body>
</html>
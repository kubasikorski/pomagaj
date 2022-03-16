@extends('frontend.layouts.apperror')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-9" id="content">
                @if (\Session::has('message'))
                    <div class="alert alert-success">
                        {!! \Session::get('message') !!}
                    </div>
                @endif
        <h3>404</h3>
                <p>Niestety, poszukiwana strona nie istnieje !</p>

            </div>
        </div>
    </div>

@endsection
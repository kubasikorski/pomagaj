@extends('backend.layouts.error')

@section('title', '403')

@section('content')
    <div class="header">
        @lang('error.unauthorized_access')
    </div>
    <div class="sub-header">
        @lang('error.unauthorized_access_info')
    </div>
    <hr>
    <div class="buttons-container">
        <a class="button" href="{{ url('/') }}">@lang('error.back_to_home')</a>
    </div>
@endsection
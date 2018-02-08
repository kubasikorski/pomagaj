@extends('backend.layouts.error')

@section('title', trans('error.page_expired'))

@section('content')
    <div class="header">
        @lang('error.page_expired')
    </div>
    <div class="sub-header">
        @lang('error.page_expired_info')
    </div>
    <hr>
    <div class="buttons-container">
        <a class="button" href="{{ url('/') }}">@lang('error.back_to_home')</a>
    </div>
@endsection
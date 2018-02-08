@extends('backend.layouts.error')

@section('title', '404')

@section('content')
    <div class="header">
        404
    </div>
    <div class="sub-header">
        @lang('error.whoops')
        <br>@lang('error.something_went_wrong')
    </div>
    <hr>
    <div class="context primary-text-color">
        @lang('error.page_doesnt_exist')
    </div>
    <div class="buttons-container">
        <a class="button" href="{{ url('/') }}">@lang('error.back_to_home')</a>
    </div>
@endsection
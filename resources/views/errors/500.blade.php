@extends('backend.layouts.error')

@section('title', trans('error.whoops'))

@section('content')
    <div class="header">
        @lang('error.whoops')
    </div>
    <div class="sub-header">
        @if($exception->getMessage())
        <br>Error message: {{ $exception->getMessage() }}
        @else
        @lang('error.we_have_a_problem')
        @endif
    </div>
    <hr>
    <div class="context primary-text-color">
        @lang('error.back_and_try_again')
        <br>@lang('error.report_error_info')
    </div>
    <div class="buttons-container">
        <a class="button" href="{{ url('/') }}">@lang('error.back_to_home')</a>
        <a class="button" href="mailto:{{ config('mail.from.address')}}">@lang('error.report_error')</a>
    </div>
@endsection
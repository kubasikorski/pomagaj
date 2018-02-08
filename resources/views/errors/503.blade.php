@extends('backend.layouts.error')

@section('title', trans('error.maintaining'))

@section('content')
    <div class="header">
        @lang('error.maintaining')
    </div>
    <div class="sub-header">
        @lang('error.maintaining_info')
    </div>
    <hr>
    <div class="context primary-text-color">
        @lang('error.maintaining_apologise')
        <br>@lang('error.maintaining_be_back_soon')
    </div>
@endsection
@extends('frontend.layouts.app')

@section('content')
    @include('content::frontend.content', ['list' => $content->center])
    {{$homecontent}}
@endsection
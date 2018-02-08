@extends('backend.layouts.app')

@section('title', gt('Magazyn plików'))

@section('content')
    <div class="panel panel-mms" id="fm-panel">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Magazyn plików')</h3>
        </div>
        <div class="panel-body p0">
            @include('filemanager::body', ['autoload' => 1])
        </div>
    </div>
@endsection
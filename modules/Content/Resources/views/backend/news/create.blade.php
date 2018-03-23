@extends('backend.layouts.app')

@section('title', gt('Tworzenie aktualności'))

@section('buttons')
    <a href="{{ route('backend.content.news.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
@endsection

@section('content')
    <form action="{{ route('backend.content.news.store', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('post') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Nowy wpis')</h3>
            </div>
            <div class="panel-body">
                @include('content::backend.news.form')
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
            </div>
        </div>
    </form>
@endsection
@include('backend.partials.wysiwyg')
@extends('backend.layouts.app')

@section('title', gt('Edycja aktualności'))

@section('buttons')
    <a href="{{ route('backend.content.news.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
    <a href="{{ route('backend.content.news.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        nowy
        wpis')</a>
    {{--<a href="{{ route('backend.content.news.publish-fb',[$model->id]) }}" class="btn btn-success"><i class="fa fa-facebook"></i> @gt('Opublikuj na Facebook')</a>--}}
@endsection

@section('content')
    <form action="{{ route('backend.content.news.update', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Edycja danych')</h3>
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
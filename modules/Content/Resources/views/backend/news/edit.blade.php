@extends('backend.layouts.app')

@section('title', gt('Edycja aktualności'))

@section('buttons')
    <a href="{{ route('backend.content.news.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
    <a href="{{ route('backend.content.news.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        nowy
        wpis')</a>
    <a href="{{ route('backend.content.news.create-fb') }}" class="btn btn-success"><i class="fa fa-facebook"></i> @gt('Utwórz z FB')</a>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-8">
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
        </div>
        <div class="col-xs-12 col-md-4">
            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Facebook')</h3>
                </div>
                <div class="panel-body">
                    <p>@if($model->fbid==null) Aktualność nie została jeszcze opublikowana na Facebook. @else Identyfikator na FB - {{$model->fbid}} @endif</p>
                </div>
                @if($model->fbid==null)
                    <div class="panel-footer">
                        {{--<a href="{{ $loginUrl }}" class="btn btn-primary"><i--}}
                                    {{--class="fa fa-facebook"></i> @gt('Zaloguj się na Facebook')</a>--}}
                        <a href="{{ route('backend.content.news.publish-fb',[$model->id]) }}" class="btn btn-success"><i
                                    class="fa fa-facebook"></i> @gt('Opublikuj na Facebook')</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@include('backend.partials.wysiwyg')
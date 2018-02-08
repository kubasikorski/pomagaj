@extends('backend.layouts.app')

@section('title', gt('Języki'))

@section('buttons')
    @grant('backend-locale-index')
    <a href="{{ route('backend.admin.locale.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>@gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-locale-create')
    <a href="{{ route('backend.admin.locale.create') }}" class="btn btn-success"><i class="fa fa-plus"></i>@gt('Dodaj wpis')</a>
    @endgrant
@endsection

@section('content')
    <form action="{{ route('backend.admin.locale.update', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Edycja')</h3>
            </div>
            <div class="panel-body">

                @include('backend.admin.locale._form')

            </div>
            <div class="panel-footer">
                @include('backend.partials.back')
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>
@endsection
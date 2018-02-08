@extends('backend.layouts.app')

@section('title', gt('Domeny'))

@section('buttons')
    @grant('backend-domain-index')
    <a href="{{ route('backend.admin.domain.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i> @gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-domain-create')
    <a href="{{ route('backend.admin.domain.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj wpis')</a>
    @endgrant
@endsection

@section('content')
    <form action="{{ route('backend.admin.domain.update', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Edycja domeny')</h3>
            </div>
            <div class="panel-body">

                @include('backend.admin.domain._form')

            </div>
            <div class="panel-footer">
                @include('backend.partials.back')
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>
@endsection
@extends('backend.layouts.app')

@section('title', gt('Edycja dziecka'))

@section('buttons')
    @grant('backend-user-index')
    <a href="{{ route('backend.crm.kids.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-user-create')
    <a href="{{ route('backend.crm.kids.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        wpis')</a>
    @endgrant
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-8">
            <form action="{{ route('backend.crm.kids.update', $model->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Edycja danych')</h3>
                    </div>
                    <div class="panel-body">

                        @include('crm::backend.kids._form')

                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-xs-12 col-md-4">
            <form action="{{ route('backend.crm.kids.password', $model->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Zmiana hasła')</h3>
                    </div>
                    <div class="panel-body">
                        @include('crm::backend.kids._password')
                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>




@endsection
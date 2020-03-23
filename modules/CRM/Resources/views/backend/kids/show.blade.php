@extends('backend.layouts.app')

@section('title', gt('Edycja dziecka'))

@section('buttons')
    @grant('backend-user-index')
    <a href="{{ route('backend.crm.kids.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-user-update')
    <a href="{{ route('backend.crm.kids.edit',[$model->id]) }}" class="btn btn-primary"><i class="fa fa-edit"></i> @gt('Edytuj
        wpis')</a>
    @endgrant
    @grant('backend-user-create')
    <a href="{{ route('backend.crm.kids.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj nowy
        wpis')</a>
    @endgrant
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-7">
            <div class="panel panel-mms">
                <div class="panel-body">
                    @include('crm::backend.kids._form')
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-md-5">
            <div class="panel panel-mms">
                <div class="panel-body">
                    <h3>{{$model->name}} {{$model->surname}}</h3>
                    <h4>{{$model->birth_date}}</h4>
                </div>
            </div>
            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Dokumenty')</h3>
                </div>
                <div class="panel-body">
                    @include('crm::backend.kids._documents',['view'=>'show'])
                </div>
            </div>

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Orzeczenie o niepełnosprawności')</h3>
                </div>
                <div class="panel-body">
                    @include('crm::backend.kids._certificates',['view'=>'show'])
                </div>
            </div>

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Regulamin')</h3>
                </div>
                <div class="panel-body">
                    <dl class="dl-horizontal">
                        <dt>Data akceptacji regulaminu</dt>
                        <dd>{{$model->regulations_accept_date}}</dd>
                        <dt>Data wpływu oświadczenia</dt>
                        <dd>{{$model->statement_date}}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('js')
    <script>
        $('.mmsfield').attr('disabled',true);
    </script>
@endsection
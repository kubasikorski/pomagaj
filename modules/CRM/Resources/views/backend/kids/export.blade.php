@extends('backend.layouts.app')

@section('title', gt('Eksport danych o dzieciach'))

@section('buttons')

@endsection

@section('content')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Wybierz pola do eksportu')</h3>
        </div>
        <div class="panel-body">

        </div>
        <div class="panel-footer">
            <a href="{{route('backend.crm.kids.export.make')}}" class="btn btn-default"><i class="fa fa-download"></i> @gt('Wykonaj eksport')</a>
        </div>
    </div>
@endsection
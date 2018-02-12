@extends('backend.layouts.app')

@section('title', gt('Lista transakcji'))

@section('buttons')
    @grant('crm-transactions-import')
    <a href="{{ route('backend.crm.transactions.import.index') }}" class="btn btn-default"><i class="fa fa-plus"></i>
        @gt('Import pliku')</a>
    @endgrant
@endsection

@section('content')

@endsection

@section('js')

@endsection
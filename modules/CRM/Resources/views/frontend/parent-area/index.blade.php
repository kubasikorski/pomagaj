@extends('frontend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-8">
            <h3>Lista transakcji</h3>
            @include('crm::frontend.parent-area.transactions')
        </div>
        <div class="col-xs-12 col-md-4">
            @include('crm::frontend.parent-area.aboutkid')
        </div>
    </div>
@endsection

@extends('backend.layouts.app')

@section('title', gt('Rejestracja dziecka'))

@section('buttons')
    @grant('backend-user-index')
    <a href="{{ route('backend.crm.kids.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i> @gt('Powrót do listy')</a>
    @endgrant
@endsection

@section('content')
    <form action="{{ route('backend.crm.kids.store') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('post') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Rejestracja')</h3>
            </div>
            <div class="panel-body">

                @include('crm::backend.kids._createform')

            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Dalej')</button>
            </div>
        </div>
    </form>
@endsection
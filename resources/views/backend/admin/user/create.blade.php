@extends('backend.layouts.app')

@section('title', gt('Użytkownicy'))

@section('buttons')
    @grant('backend-user-index')
    <a href="{{ route('backend.admin.user.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i> @gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-user-create')
    <a href="{{ route('backend.admin.user.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj wpis')</a>
    @endgrant
@endsection

@section('content')
    <form action="{{ route('backend.admin.user.store') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('post') }}

        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Dodawanie')</h3>
            </div>
            <div class="panel-body">

                @include('backend.admin.user._form')
                @include('backend.admin.user._password')

            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>
@endsection
@section('js')
    <script type="text/javascript">
        $(function () {
            $('.datepicker').datetimepicker({
                locale: 'pl',
                format: 'YYYY-MM-DD'
            });
        });
    </script>
@endsection
@extends('frontend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-8">
            <h3>Lista transakcji</h3>
            @include('crm::frontend.parent-area.transactions-filter')
            <hr>
            @include('crm::frontend.parent-area.transactions')
        </div>
        <div class="col-xs-12 col-md-4">
            @include('crm::frontend.parent-area.aboutkid')
        </div>
    </div>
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
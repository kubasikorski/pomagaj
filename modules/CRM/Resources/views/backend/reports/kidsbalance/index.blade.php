@extends('backend.layouts.app')

@section('title', gt('Lista transakcji'))
@section('buttons')

@endsection

@section('content')
    @include('crm::backend.reports.kidsbalance.filter')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">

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
            $('.datatable').DataTable({
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5'
                ],
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [],
                stateSave: true,
                "order": [[1, "asc"]],
                "columnDefs": [

                ],
                "language": {
                    "url": "/backend/datatables/pl.json"
                }
            });
        });
    </script>
@endsection
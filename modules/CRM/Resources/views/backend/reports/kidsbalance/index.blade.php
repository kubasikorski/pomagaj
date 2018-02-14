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
            @if(isset($list) && !is_null($list))
                <h3>Saldo: {{$total_balance}} PLN</h3>
                <hr>
                <table class="table-responsive  table table-striped datatable">
                    <thead>
                    <tr>
                        <th>@gt('Nazwisko')</th>
                        <th>@gt('Imię')</th>
                        <th>@gt('Suma wpłat')</th>
                        <th>@gt('Suma wypłat')</th>
                        <th>@gt('Saldo')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($list as $v)
                        <tr>
                            <td>{{$v->surname}}</td>
                            <td>{{$v->name}}</td>
                            <td>{{$v->in}}</td>
                            <td>{{$v->out}}</td>
                            <td>{{$v->nbalance}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p>@gt('Lista jest pusta.')</p>
            @endif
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
                "order": [[0, "asc"]],
                "columnDefs": [],
                "language": {
                    "url": "/backend/datatables/pl.json"
                }
            });
        });
    </script>
@endsection
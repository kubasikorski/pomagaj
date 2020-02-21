@extends('backend.layouts.app')

@section('title', gt('Akceptacje regulaminu'))
@section('buttons')
    @if(isset($list) && !is_null($list))
        <a href="{{ route('backend.crm.reports.regulations-acceptance.xls') }}" class="btn btn-primary"><i
                    class="fa fa-file-excel-o"></i> Eksport do XLS</a>
    @endif
@endsection

@section('content')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">
            @if(isset($list) && !is_null($list))
                <table class="table-responsive  table table-striped datatable">
                    <thead>
                    <tr>
                        <th>@gt('Imię')</th>
                        <th>@gt('Nazwisko')</th>
                        <th>@gt('Data akceptacji regulaminu')</th>
                        <th>@gt('Data wpływu oświadczenia')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($list as $v)
                        <tr>
                            <td>{{$v->name}}</td>
                            <td>{{$v->surname}}</td>
                            <td>{{$v->regulations_accept_date}}</td>
                            <td>{{$v->statement_date}}</td>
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
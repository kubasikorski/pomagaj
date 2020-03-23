@extends('backend.layouts.app')

@section('title', gt('Lista transakcji'))
@section('buttons')
    @grant('crm-transactions-import')
    <a href="{{ route('backend.crm.transactions.import.index') }}" class="btn btn-default"><i class="fa fa-plus"></i>
        @gt('Import pliku')</a>
    @endgrant
@endsection

@section('content')
    @include('crm::backend.transactions.list.filter')

    @if($aboutKid)
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Dziecko')</h3>
            </div>
            <div class="panel-body">
                <h3><a href="{{ route('backend.crm.kids.show', $aboutKid->id) }}"
                       class="btn btn-xs btn-default"><i class="fa fa-fw fa-search"></i></a> {{$aboutKid->surname}} {{$aboutKid->name}}</h3>

                <dl class="dl-horizontal">
                    <dt>Data akceptacji regulaminu</dt>
                    <dd>{{$aboutKid->regulations_accept_date}}</dd>
                    <dt>Data wpływu oświadczenia</dt>
                    <dd>{{$aboutKid->statement_date}}</dd>
                </dl>
            </div>
        </div>
    @endif

    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">
            @if(isset($list) && !is_null($list))
                <h3>Saldo: {{$balance}} PLN</h3>
                <hr>
                <table class="table-responsive table table-striped datatable">
                    <thead>
                    <tr>
                        <th>@gt('Podopieczny')</th>
                        <th>@gt('Numer księgowy')</th>
                        <th>@gt('Data operacji')</th>
                        <th>@gt('Dowód księgowy')</th>
                        <th>@gt('Wpłata')</th>
                        <th>@gt('Wypłata')</th>
                        <th>@gt('Tytułem')</th>
                        <th>@gt('Kontrahent')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($list as $v)
                        <tr>
                            <td>@if($v->kid){{$v->kid->surname}} {{$v->kid->name}}@else ? @endif</td>
                            <td>@if($v->kid){{$v->kid->accountant_number}}@else ? @endif</td>
                            <td>{{ $v->data_operacji }}</td>
                            <td>{{ $v->dowod_ksiegowy }}</td>
                            <td>{{ $v->wplata }}</td>
                            <td>{{ $v->wyplata }}</td>
                            <td>{{ $v->tytulem }}</td>
                            <td>{{ $v->kontrahent }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <hr>
                <a href="{{ route('backend.crm.transactions.list.xls') }}" class="btn btn-primary"><i
                            class="fa fa-file-excel-o"></i> Eksport do XLS</a>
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
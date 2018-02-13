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
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">
            @if(isset($list) && !is_null($list))
                <h3>Saldo: {{$balance}} PLN</h3>
                <hr>
                <div class="table-responsive ">
                    <table class="table table-striped datatable">
                        <thead>
                        <tr>
                            <th>@gt('Podopieczny')</th>
                            <th>@gt('Data operacji')</th>
                            <th>@gt('Dowód księgowy')</th>
                            <th>@gt('Wpłata')</th>
                            <th>@gt('Wypłata')</th>
                            <th>@gt('Tytułem')</th>
                            <th>@gt('Kontrahent')</th>
                            <th>@gt('Kategoria')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $v)
                            <tr>
                                <td>{{$v->kid->surname}} {{$v->kid->name}}</td>
                                <td>{{ $v->data_operacji }}</td>
                                <td>{{ $v->dowod_ksiegowy }}</td>
                                <td>{{ $v->wplata }}</td>
                                <td>{{ $v->wyplata }}</td>
                                <td>{{ $v->tytulem }}</td>
                                <td>{{ $v->kontrahent }}</td>
                                <td>{{ $v->kategoria }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                {{--                {!! $list->links() !!}--}}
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
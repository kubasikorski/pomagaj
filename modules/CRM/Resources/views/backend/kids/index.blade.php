@extends('backend.layouts.app')

@section('title', gt('Zarządzanie listą dzieci'))

@section('buttons')
    @grant('crm-kids-create')
    <a href="{{ route('backend.crm.kids.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        wpis')</a>
    <a href="{{ route('backend.crm.kids.import') }}" class="btn btn-primary"><i class="fa fa-download"></i>
        @gt('Importuj
        wpisy ze starej bazy')</a>
    @endgrant
@endsection

@section('content')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">

            @if($list->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped datatable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>@gt('Nazwisko')</th>
                            <th>@gt('Imię')</th>
                            <th>@gt('Numer księgowy')</th>
                            <th>@gt('Opiekun')</th>
                            <th>@gt('Saldo')</th>
                            <th>@gt('Status')</th>
                            <th class="action">@gt('Akcje')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $v)
                            <tr>
                                <th scope="row">{{ $v->id }}</th>
                                <td>{{ $v->surname }}</td>
                                <td>{{ $v->name }}</td>
                                <td>{{ $v->accountant_number }}</td>
                                <td>{{ $v->legal_guardian_name }}<br>{{$v->legal_guardian_phone}}</td>
                                <td> {{$v->balance}}</td>
                                <td> {{$v->is_visible}}</td>
                                <td class="action">
                                    @grant('crm-kids-index')
                                    <a href="{{ route('backend.crm.kids.show', $v->id) }}"
                                       class="btn btn-xs btn-default"><i class="fa fa-fw fa-search"></i></a>
                                    @endgrant
                                    @grant('crm-kids-update')
                                    <a href="{{ route('backend.crm.kids.edit', $v->id) }}"
                                       class="btn btn-xs btn-default"><i class="fa fa-fw fa-edit"></i></a>
                                    @endgrant
                                    @grant('crm-kids-delete')
                                    <form method="post" action="{{ route('backend.crm.kids.destroy', $v->id) }}"
                                          class="form-delete">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="button" class="confirm-delete btn btn-xs btn-danger"><i
                                                    class="fa fa-fw fa-trash"></i></button>
                                    </form>
                                    @endgrant
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p>@gt('Lista jest pusta.')</p>
            @endif

        </div>
    </div>
@endsection

@section('js')
    <script>

        $.fn.dataTable.ext.type.order['polish'] = function (d) {
            switch (d) {

            }
            return 0;
        };

        $(document).ready(function () {
            $('.datatable').DataTable({
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [],
                stateSave: true,
                "order": [[1, "asc"]],
                "columnDefs": [
                    {"orderable": false, "targets": [7]},
                    {
                        "type": "polish",
                        "targets": [1, 2]
                    }
                ],
                "language": {
                    "url": "/backend/datatables/pl.json"
                }
            });
        });

    </script>
@endsection
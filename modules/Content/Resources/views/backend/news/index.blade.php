@extends('backend.layouts.app')

@section('title', gt('Lista aktualności'))

@section('buttons')
    <a href="{{ route('backend.content.news.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        wpis')</a>
    <a href="{{ route('backend.content.news.create-fb') }}" class="btn btn-primary"><i class="fa fa-facebook"></i> @gt('Utwórz z FB')</a>
    <a href="{{ route('backend.content.news.fb-token') }}" class="btn btn-default"><i class="fa fa-facebook"></i> @gt('Token FB')</a>
@endsection

@section('content')
    @include('content::backend.news.filter')
    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista')</h3>
        </div>
        <div class="panel-body">

            @if($list)
                <div class="table-responsive">
                    <table class="table table-striped datatable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>@gt('Data')</th>
                            <th>@gt('Tytuł')</th>
                            <th>@gt('Grupa')</th>
                            <th class="action">@gt('Akcje')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $v)
                            <tr>
                                <th scope="row">{{ $v->id }}</th>
                                <td>{{ $v->date }}</td>
                                <td><a href="{{ route('backend.content.news.edit', $v->id) }}">{{ $v->title }}</a></td>
                                <td>{{ $v->group->title}}</td>

                                <td class="action">
                                    <a href="{{ route('backend.content.news.edit', $v->id) }}"
                                       class="btn btn-xs btn-default"><i class="fa fa-fw fa-edit"></i></a>
                                    <form method="post" action="{{ route('backend.content.news.destroy', $v->id) }}"
                                          class="form-delete">
                                        {{ csrf_field() }}
                                        {{ method_field('DELETE') }}
                                        <button type="button" class="confirm-delete btn btn-xs btn-danger"><i
                                                    class="fa fa-fw fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                {{$list->links()}}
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
                paginate: false,
                searching: false,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [],
                stateSave: true,
                "order": [[1, "desc"]],
                "columnDefs": [
                    {"orderable": false, "targets": [4]},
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
@extends('backend.layouts.app')

@section('title', gt('Użytkownicy'))

@section('buttons')
    @grant('backend-user-create')
    <a href="{{ route('backend.admin.user.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj
        wpis')</a>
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
                            <th>@gt('Nazwa użytkownika')</th>
                            <th>@gt('E-mail')</th>
                            <th>@gt('Nazwa')</th>
                            <th>@gt('Aktywne')</th>
                            <th class="action">@gt('Akcje')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($list as $v)
                            <tr>
                                <th scope="row">{{ $v->id }}</th>
                                <td>{{ $v->username }}</td>
                                <td>{{ $v->email }}</td>
                                <td>{{ $v->name }}</td>
                                <td>{{ $v->is_active }}</td>
                                <td class="action">
                                    @grant('backend-user-update')
                                    <a href="{{ route('backend.admin.user.edit', $v->id) }}"
                                       class="btn btn-xs btn-default"><i class="fa fa-fw fa-edit"></i></a>
                                    @endgrant
                                    @grant('backend-user-delete')
                                    <form method="post" action="{{ route('backend.admin.user.destroy', $v->id) }}"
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
    <script type="text/javascript">
        $(document).ready(function () {
            $('.datatable').DataTable();
        });
    </script>
@endsection
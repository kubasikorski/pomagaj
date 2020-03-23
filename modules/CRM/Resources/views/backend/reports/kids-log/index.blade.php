@extends('backend.layouts.app')

@section('title', gt('Historia zmian'))
@section('buttons')

@endsection

@section('content')


    @if($details)

    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Detale wybranej zmiany')</h3>
        </div>
        <div class="panel-body">
            @foreach($details->changes as $key=>$changelist)
                <h3>{{$key}}</h3>
                <table class="table">
                    @foreach($changelist as $key=>$value)
                        <tr>
                            <td>{{$key}}</td>
                            <td>{{$value}}</td>
                        </tr>
                    @endforeach
                </table>
            @endforeach
        </div>
    </div>

    @endif

    <div class="panel panel-mms">
        <div class="panel-heading">
            <h3 class="panel-title">@gt('Lista zmian wpisów dzieci')</h3>
        </div>
        <div class="panel-body">
            @if(isset($list) && !is_null($list))
                <table class="table-responsive  table table-striped datatable">
                    <thead>
                    <tr>
                        <th>@gt('Data')</th>
                        <th>@gt('Użytkownik')</th>
                        <th>@gt('Model')</th>
                        <th>@gt('Dziecko')</th>
                        <th>@gt('Akcja')</th>
                        <th>@gt('Zmiany')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($list as $key=>$v)
                        <tr>
                            <td>{{$v->created_at}}</td>
                            <td>{{$v->causer->username}}</td>
                            <td>{{$v->subject_type}}</td>
                            <td>@if($v->subject)<a href="{{ route('backend.crm.kids.show', $v->subject->id) }}">{{$v->subject->surname}} {{$v->subject->name}}</a>@endif</td>
                            <td>{{$v->description}}</td>
                            <td><a href="{{route('backend.crm.reports.kids-log.index',$key)}}">Pokaż listę zmian</a></td>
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
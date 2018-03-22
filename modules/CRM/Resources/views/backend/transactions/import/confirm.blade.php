@extends('backend.layouts.app')

@section('title', gt('Potwierdź import danych'))

@section('buttons')
    <form action="{{ route('backend.crm.transactions.import.make',[$file]) }}" method="post"
          enctype="multipart/form-data">
        {{ csrf_field() }}
        {{ method_field('post') }}
        <button type="submit" class="btn btn-primary">@gt('Potwierdź import')</button>
        <a href="{{route('backend.crm.transactions.import.remove',[$file])}}" class="confirm btn btn-danger">@gt('Usuń plik importu')</a>
    </form>
@endsection

@section('content')

    <div class="panel panel-mms">

            <div class="panel-heading">
                <h3 class="panel-title">@gt('Potwierdź import danych')</h3>
            </div>
            <div class="panel-body">
                <table class="table table-bordered table-responsive">
                    @foreach($data as $key=>$item)
                        @if($item[0]!='')
                            <tr>
                                <td>{{$item[0]}}</td>
                                <td>{{$item[1]}}</td>
                                <td>{{$item[2]}}</td>
                                <td>{{$item[3]}}</td>
                                <td>{{$item[4]}}</td>
                                <td>{{$item[5]}}</td>
                                <td>{{$item[6]}}</td>
                                <td>{{$item[7]}}</td>
                                <td>{{$item[8]}}</td>
                                <td>{{$item[9]}}</td>
                                <td>{{$item[10]}}</td>
                                <td>{{$item[11]}}</td>
                                <td>{{$item[12]}}</td>
                                <td>{{$item[13]}}</td>
                                <td>{{$item[14]}}</td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </div>
    </div>
@endsection

@section('js')

@endsection
@extends('backend.layouts.app')

@section('title', gt('Eksport danych o dzieciach'))

@section('buttons')

@endsection

@section('content')
    <form method="post" action="{{route('backend.crm.kids.export.make')}}">
        {{ csrf_field() }}
        {{ method_field('POST') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Wybierz pola do eksportu')</h3>
            </div>
            <div class="panel-body">
                @foreach($fields as $key=>$name)
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" value="{{$key}}" name="field[]">
                            {{$name}}
                        </label>
                    </div>
                @endforeach
            </div>
            <div class="panel-footer">
                <button type="submit" class=" btn btn-primary"><i
                            class="fa fa-fw fa-download"></i> @gt('Wykonaj eksport')
                </button>
            </div>
        </div>
    </form>
@endsection
@extends('backend.layouts.app')

@section('title', gt('Import pliku transakcji'))

@section('buttons')


@endsection

@section('content')

    <div class="panel panel-mms">
        <form action="{{ route('backend.crm.transactions.import.upload') }}" method="post"
              enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('post') }}
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Wybierz plik transakcji')</h3>
            </div>
            <div class="panel-body">
                <div class="form-group{{ $errors->has('import_file') ? ' has-error' : '' }}">
                    <label for="f_import_file">@gt('Wybierz plik .csv')<sup>*</sup> </label>
                    <input required type="file" name="import_file"
                           value="" id="f_import_file" class="mmsfield form-control"/>
                    @if ($errors->has('import_file'))
                        <span class="help-block"><strong>{{ $errors->first('import_file') }}</strong></span>
                    @endif
                </div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Wczytaj plik')</button>
            </div>
        </form>
    </div>
    @if(isset($files) && count($files)>0)
        <div class="panel panel-mms">

            <div class="panel-heading">
                <h3 class="panel-title">@gt('Lista przesłanych plików')</h3>
            </div>
            <div class="panel-body">
                @foreach($files as $file)
                    <p><a href="{{route('backend.crm.transactions.import.confirm',[$file])}}">{{$file}}</a></p>
                @endforeach
            </div>
        </div>
    @endif
@endsection

@section('js')

@endsection
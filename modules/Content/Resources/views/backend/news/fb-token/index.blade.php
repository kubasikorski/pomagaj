@extends('backend.layouts.app')

@section('title', gt('Wymiana tokena Facebook'))

@section('buttons')
    <a href="{{ route('backend.content.news.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
@endsection

@section('content')
    <form action="{{ route('backend.content.news.fb-token.store') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('post') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Page token')</h3>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label for="content">@gt('Token')</label>
                    <textarea type="text" name="fbtoken" id="fbtoken" class="form-control">{{ old('fbtoken', $fbtoken) }}</textarea>
                    @if ($errors->has('fbtoken'))
                        <div class="help-block"><strong>{{ $errors->first('fbtoken') }}</strong></div>
                    @endif
                </div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
            </div>
        </div>
    </form>
@endsection
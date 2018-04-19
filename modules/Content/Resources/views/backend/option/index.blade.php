@extends('backend.layouts.app')
@section('title', gt('Ustawienia'))
@section('content')
    <form action="{{ route('backend.content.option.update') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('put') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Lista')</h3>
            </div>
            <div class="panel-body">

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group{{ $errors->has('option.top_banner_image') ? ' has-error' : '' }}">
                            <label>@gt('Główny banner - plik')</label>
                            <file-manager-file name="option[top_banner_image]"
                                               :file='{!! $list->get('top_banner_image')->file or 'null' !!}'></file-manager-file>
                            @if ($errors->has('option.top_banner_image'))
                                <div class="help-block"><strong>{{ $errors->first('option.top_banner_image') }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group{{ $errors->has('option.top_banner_url') ? ' has-error' : '' }}">
                            <label>@gt('Główny banner - link')</label>
                            <input type="text" size="20" class="form-control" name="option[top_banner_url]" value="{{$list->get('top_banner_url')->value}}">
                            @if ($errors->has('option.top_banner_url'))
                                <div class="help-block"><strong>{{ $errors->first('option.top_banner_url') }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz')</button>
            </div>
        </div>
    </form>
@endsection
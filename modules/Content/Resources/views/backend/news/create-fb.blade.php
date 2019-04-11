@extends('backend.layouts.app')

@section('title', gt('Tworzenie aktualności z Facebook'))

@section('buttons')
    <a href="{{ route('backend.content.news.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
@endsection

@section('content')
    <form action="{{ route('backend.content.news.store-fb', $model->id) }}" method="post">
        {{ csrf_field() }}
        {{ method_field('post') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Nowy wpis')</h3>
            </div>
            <div class="panel-body">
                <h3>Grupa</h3>
                <div class="form-group{{ $errors->has('group_id') ? ' has-error' : '' }}">
                    <select required name="group_id" id="group_id" class="form-control">
                        <option value="">- wybierz -</option>
                        @foreach($groups as $group)
                            <option @if(old('group_id', $model->group_id) == $group->id)selected
                                    @endif value="{{$group->id}}">{{$group->title}}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('group_id'))
                        <div class="help-block"><strong>{{ $errors->first('group_id') }}</strong></div>
                    @endif
                </div>
                <h3>Wpis z FB</h3>
                <div class="form-group{{ $errors->has('fb_id') ? ' has-error' : '' }}">
                    <select required name="fb_id" id="fb_id" class="form-control">
                        <option value="">- wybierz -</option>
                        @foreach($facebook_feed->data as $fbitem)
                            <option @if(old('fb_id', $model->fb_id) == $fbitem->id)selected
                                    @endif value="{{$fbitem->id}}">{{$fbitem->created_time}} @if(isset($fbitem->message)){{$fbitem->message}}@endif</option>
                        @endforeach
                    </select>
                    @if ($errors->has('fb_id'))
                        <div class="help-block"><strong>{{ $errors->first('fb_id') }}</strong></div>
                    @endif
                </div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
            </div>
        </div>
    </form>
@endsection
@include('backend.partials.wysiwyg')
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
                    <textarea type="text" name="fbtoken" id="fbtoken"
                              class="form-control">{{ old('fbtoken', $fbtoken) }}</textarea>
                    @if ($errors->has('fbtoken'))
                        <div class="help-block"><strong>{{ $errors->first('fbtoken') }}</strong></div>
                    @endif
                </div>
                <div id="fb-root"></div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
            </div>
        </div>
    </form>
    <form action="{{ route('backend.content.news.fb-token.create') }}" method="post">
        {{ csrf_field() }}
        {{ method_field('post') }}
        <div class="panel panel-mms">
            <div class="panel-heading">
                <h3 class="panel-title">@gt('Fb login')</h3>
            </div>
            <div class="panel-body">
                <div id="fb">
                    <div class="form-group">
                        <label for="content">@gt('fb_appid')</label>
                        <textarea class="form-control" name="fb_appid" readonly id="fb_appid"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="content">@gt('fb_userid')</label>
                        <textarea class="form-control" name="fb_userid" readonly id="fb_userid"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="content">@gt('accessToken')</label>
                        <textarea class="form-control" name="fb_accessToken" readonly id="fb_accessToken"></textarea>
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <button type="submit" class="btn btn-primary">@gt('Wygeneruj page token')</button>
            </div>
        </div>
    </form>

@endsection

@section('js')
    <script>
        var appid = '1725942464163268';
        $(document).ready(function () {
            function setResponse(response) {
                var uid = response.authResponse.userID;
                var accessToken = response.authResponse.accessToken;
                $('#fb_appid').val(appid)
                $('#fb_userid').val(uid)
                $('#fb_accessToken').val(accessToken)
            }

            $.ajaxSetup({cache: true});
            $.getScript('https://connect.facebook.net/en_US/sdk.js', function () {
                FB.init({
                    appId: appid,
                    version: 'v19.0'
                });
                $('#loginbutton,#feedbutton').removeAttr('disabled');
                FB.getLoginStatus(function (response) {
                    if (response.status === 'connected') {
                        setResponse(response)
                    } else if (response.status === 'not_authorized') {
                    } else {
                        FB.login(function (response) {
                            if (response.authResponse) {
                                setResponse(response)
                            }
                        }, {scope: 'pages_show_list,business_management,pages_read_engagement,pages_read_user_content,pages_manage_posts'});
                    }
                });
            });
        });
    </script>
@endsection
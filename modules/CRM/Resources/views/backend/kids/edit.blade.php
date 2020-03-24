@extends('backend.layouts.app')

@section('title', gt('Edycja dziecka'))

@section('buttons')
    @grant('backend-user-index')
    <a href="{{ route('backend.crm.kids.index') }}" class="btn btn-default"><i class="fa fa-chevron-left"></i>
        @gt('Powrót do listy')</a>
    @endgrant
    @grant('backend-user-create')
    <a href="{{ route('backend.crm.kids.create') }}" class="btn btn-success"><i class="fa fa-plus"></i> @gt('Dodaj nowy
        wpis')</a>
    @endgrant
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-7">
            <form action="{{ route('backend.crm.kids.update', $model->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Edycja danych')</h3>
                    </div>
                    <div class="panel-body">

                        @include('crm::backend.kids._form')
                        @include('crm::backend.kids._cmsform')

                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-xs-12 col-md-5">
            <div class="panel panel-mms">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-4 col-md-2">
                            @if($model->photo_file == null)
                                <img src="/backend/images/profile-pictures.png" class="img-responsive">
                                <br>
                                <a href="#" class="openmodal-photos btn btn-xs btn-default"><i
                                            class="fa fa-edit"></i></a>
                            @else
                                <img src="/imagecache/kid_template/kids-photos/{{$model->id}}/{{$model->photo_file}}" class="img-responsive"
                                     style="border-radius: 50%;">
                                <br>
                                <a href="#" class="openmodal-photos btn btn-xs btn-default"><i
                                            class="fa fa-edit"></i></a> <a
                                        href="{{route('backend.crm.kids.photo.delete',[$model->id])}}"
                                        class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>
                            @endif

                        </div>
                        <div class="col-xs-8 col-md-10">
                            <h3>{{$model->name}} {{$model->surname}}</h3>
                            <h4>{{$model->birth_date}}</h4>
                        </div>
                    </div>

                </div>
            </div>

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Dokumenty')</h3>
                </div>
                <div class="panel-body">
                    @include('crm::backend.kids._documents',['view'=>'edit'])
                </div>
                <div class="panel-footer">
                    <a href="#" class="btn btn-default openmodal-documents"><i class="fa fa-plus"></i> @gt('Dodaj
                        wpis')</a>
                </div>
            </div>

            <div class="panel panel-mms">
                <div class="panel-heading">
                    <h3 class="panel-title">@gt('Orzeczenie o niepełnosprawności')</h3>
                </div>
                <div class="panel-body">
                    @include('crm::backend.kids._certificates',['view'=>'edit'])
                </div>
                <div class="panel-footer">
                    <a href="#" class="btn btn-default openmodal-certificates"><i class="fa fa-plus"></i> @gt('Dodaj
                        wpis')</a>
                </div>
            </div>

            <form action="{{ route('backend.crm.kids.password', $model->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('put') }}

                <div class="panel panel-mms">
                    <div class="panel-heading">
                        <h3 class="panel-title">@gt('Dostęp dla rodziców')</h3>
                    </div>
                    <div class="panel-body">
                        @include('crm::backend.kids._password')
                    </div>
                    <div class="panel-footer">
                        <button type="submit" class="btn btn-primary">@gt('Zapisz zmiany')</button>
                    </div>
                </div>
            </form>
            @include('crm::backend.kids.elearning.index')
        </div>
    </div>
    @include('crm::backend.kids.modals._certmodal')
    @include('crm::backend.kids.modals._photomodal')
    @include('crm::backend.kids.modals._documentsmodal')
@endsection

@section('js2')
    <script type="text/javascript">
        $('.openmodal-certificates').click(function (event) {
            $('#kid-certificates-modal').modal('show');
            event.preventDefault()
        });
        $('.openmodal-documents').click(function (event) {
            $('#kid-documents-modal').modal('show');
            event.preventDefault()
        });
        $('.openmodal-photos').click(function (event) {
            $('#kid-photos-modal').modal('show');
            event.preventDefault()
        });

        $(function () {
            $('.datepicker').datetimepicker({
                locale: 'pl',
                format: 'YYYY-MM-DD'
            });
        });
    </script>
@endsection
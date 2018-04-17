@extends('frontend.layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <ul id="breadcrumbtitle">
                    <li class="bread"><a href="/">@gt('Strona główna')</a></li>
                    <li class="bread"><a href="{{ route('frontend.parent-area.index', $lang) }}">Strefa rodziców</a>
                    </li>
                    <li class="bread"><a
                                href="{{ route('frontend.parent-area.index', $lang) }}">{{$kid->name}} {{$kid->surname}}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                {{--<h3>Lista transakcji</h3>--}}
                {{--@include('crm::frontend.parent-area.transactions-filter')--}}
                {{--<hr>--}}
                {{--@include('crm::frontend.parent-area.transactions')--}}
                @include('crm::frontend.parent-area.aboutkid')
            </div>
            <div class="col-lg-3 col-md-12">

                @include('crm::frontend.parent-area.rightnav',['active'=>'index'])
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script type="text/javascript">
        $(function () {
            $('.datepicker').datetimepicker({
                locale: 'pl',
                format: 'YYYY-MM-DD'
            });
        });
    </script>
@endsection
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
                    <li class="bread"><a
                                href="{{ route('frontend.parent-area.transactions', $lang) }}">Saldo i transakcje</a>
                    </li>
                    <li class="crumb"><h1>Saldo i transakcje</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @include('crm::frontend.parent-area.transactions-list')
            </div>
            <div class="col-lg-3 col-md-12">
                @include('crm::frontend.parent-area.rightnav',['active'=>'transactions'])
                @include('crm::frontend.parent-area.transactions-filter')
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
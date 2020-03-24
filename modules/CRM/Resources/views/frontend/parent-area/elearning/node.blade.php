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
                                href="{{ route('frontend.parent-area.elearning.index', $lang) }}">E-learning</a>
                    </li>
                    @if(isset($node->ancestors) && count($node->ancestors)>0)
                        @foreach($node->ancestors as $anc)
                            <li class="bread"><a
                                        href="{{ route('frontend.parent-area.elearning.getNode', [$lang,$anc->id]) }}">{{$anc->title}}</a>
                            </li>
                        @endforeach
                    @endif

                    <li class="bread"><a
                                href="{{ route('frontend.parent-area.elearning.getNode', [$lang,$node->id]) }}">{{$node->title}}</a>
                    </li>
                    <li class="crumb"><h1>E-learning - {{$node->title}}</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                @include('crm::frontend.parent-area.elearning.elements.nodes',['check_grants'=>true,'use_node'=>$node,'child_nodes'=>$child_nodes])
                @include('crm::frontend.parent-area.elearning.elements.content',['use_node'=>$node,'content'=>$content])
            </div>
            <div class="col-lg-3 col-md-12">
                @include('crm::frontend.parent-area.rightnav',['active'=>'elearning'])
            </div>
        </div>
    </div>
@endsection
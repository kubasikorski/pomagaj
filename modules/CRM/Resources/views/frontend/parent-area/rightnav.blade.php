<ul class="bg-col-2 asidemenu">
    <li class="title">{{$kid->name}} {{$kid->surname}}</li>
    <li class="link"><a class="@if($active == 'index')active @endif" href="{{route('frontend.parent-area.index',['pl'])}}">Informacje o dziecku</a></li>
    <li class="link"><a class="@if($active == 'documents')active @endif" href="{{route('frontend.parent-area.documents',['pl'])}}">Ważne dokumenty</a></li>
    @if(isset($kid->transactions) && count($kid->transactions)>0)
    <li class="link"><a class="@if($active == 'transactions')active @endif" href="{{route('frontend.parent-area.transactions',['pl'])}}">Saldo i transakcje</a></li>
    @endif
    <li class="link"><a class="@if($active == 'opinions')active @endif" href="{{route('frontend.parent-area.opinions',['pl'])}}">@if(!$kid->validCertificate)<i class="fa fa-warning"></i> @endif Orzeczenia</a></li>
    @if($kid->hasElearningGrants)
    <li class="link"><a class="@if($active == 'elearning')active @endif" href="{{route('frontend.parent-area.elearning.index',['pl'])}}">E-learning</a></li>
    @endif
    @if($kid->hasAcceptedRegulations && !$kid->hasAcceptedStatement)<li class="link"><a class="@if($active == 'statement')active @endif" href="{{route('frontend.parent-area.new-regulations-statement',['pl'])}}">Oświadczenie</a></li>@endif
    <li class="link"><a class="@if($active == 'logout')active @endif" href="{{route('frontend.logout',['pl'])}}">Wyloguj się</a></li>
</ul>
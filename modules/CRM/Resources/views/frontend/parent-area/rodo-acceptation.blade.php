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
                    <li class="crumb"><h1>Obowiązek informacyjny</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                <p>
                    W związku z wejściem w życie od 25 maja 2018 r. Rozporządzenia Parlamentu
                    Europejskiego i Rady (UE) 2016/679 (RODO) informujemy, że:<br>
                    Administratorem danych osobowych jest Fundacja Dzieciom &quot;POMAGAJ&quot; z siedzibą w
                    Wolicy, ul. Radosna 1 (62-872 Godziesze Małe).<br>
                    Administrator w ramach Systemu Do Obsługi Subkont Podopiecznych (System
                    &quot;PODOPIECZNI&quot;) przetwarza następujące dane osobowe:<br>
                </p>
                <ul>
                    <li>dane osobowe podopiecznych – imię (imiona) i nazwisko, data i miejsce urodzenia,
                        numer pesel, e-mail, nr telefonu, adres zamieszkania, dane rodziców (prawnych
                        opiekunów), informacje o orzeczeniach lekarskich, informacje o rozpoznanych
                        chorobach, informacje o przebiegu leczenia i opis choroby podopiecznego, wizerunek
                        podopiecznego;
                    </li>
                    <li>dane osobowe rodziców (prawnych opiekunów) – imię, nazwisko, adres zamieszkania,
                        e-mail, numer telefonu.
                    </li>
                </ul>
                <p>
                    Administrator przetwarza dane osobowe w celu realizacji wykonywania zadań w sferze
                    publicznej organizacji pożytku publicznego na podstawie ustawy z dnia 24 kwietnia 2003
                    roku o działalności pożytku publicznego i wolontariacie (Dz.U. z 2003 Nr 96 poz. 873 z
                    późniejszymi zmianami).<br>
                    <br>
                    Administrator powierza przetwarzanie danych osobowych firmie CUBEDEV Robert Sikorski,
                    z siedzibą w Gdańsku (80-282), ul. Srebrniki 5b/20, w ramach świadczenia usługi utrzymania
                    Systemu &quot;PODOPIECZNI&quot; tylko i wyłącznie w tym celu. CUBEDEV jest wiarygodnym
                    partnerem spełniającym bardzo wysokie wymagania dotyczące ochrony danych osobowych.
                </p>
                <a href="{{route('frontend.parent-area.rodo-submit', ['pl'])}}" class="btn btn-primary">Rozumiem,
                    przyjmuję do wiadomości i akceptuję</a>
                <br><br>
            </div>
            <div class="col-lg-3 col-md-12">
                @include('crm::frontend.parent-area.rightnav',['active'=>'index'])
            </div>
        </div>
    </div>
@endsection
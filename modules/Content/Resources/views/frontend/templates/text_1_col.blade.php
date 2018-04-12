@extends('frontend.layouts.app')

@section('content')
    {{--@include('frontend.partials.breadcrumbs')--}}
    {{--@include('content::frontend.content', ['list' => $content->center])--}}
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @include('frontend.partials.breadcrumbs')
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                <p class="lead">Centrum Edukacyjno-Rehabilitacyjne TĘCZA w miejscowości Wolica pod Kaliszem to Ośrodek Rewalidacyjno-Wychowawczy utworzony  w 2012 roku, który jest niepubliczną specjalistyczną placówką oświatową. Obowiązek szkolny  może tu realizować ok. 60 uczniów w wieku 3-25 lat z głęboką niepełnosprawnością intelektualną lub z niepełnosprawnościami sprzężonymi, czy z autyzmem. Oferujemy naszym podopiecznym zajęcia, zarówno w formie indywidualnej w domu, jak i zespołowej (oddział przedszkolny, zespoły rewalidacyjno-wychowawcze, zespoły edukacyjno-terapeutyczne). </p>
                <p>Specjalizujemy się w kształceniu i rehabilitacji osób z Kalisza oraz powiatów ościennych.</p><img class="img-right img-fluid" src="http://via.placeholder.com/400x300" alt="">
                <p>Nasz ośrodek o powierzchni 1500 m.kw. położony jest w pięknej okolicy wśród łąk i lasów na 1,5 ha działce. Do dyspozycji mamy 10 sal dydaktycznych, salę rehabilitacyjną, salę integracji sensorycznej, salę doświadczania świata, salę zabiegów fizjoterapeutycznych oraz wiele gabinetów  m. in. psychologa, pedagoga, lekarski, dogoterapii, arteterapii.</p>
                <h3>Największy nacisk kładziemy na:</h3>
                <ul>
                    <li>zdobywanie przez uczniów maksymalnej niezależności w zakresie samoobsługi i zaspokajania podstawowych potrzeb życiowych np. nauka samodzielnego jedzenia, ubieranie</li>
                    <li>usprawnianie rozwoju psychoruchowego</li>
                    <li>rozwijanie komunikacji i alternatywnych metod komunikowania się</li>
                </ul>
                <p>Nad prawidłowym przebiegiem zajęć czuwa wykwalifikowana kadra specjalistów: nauczyciele-oligofrenopedagodzy, psycholodzy, logopedzi, fizjoterapeuci i personel pomocniczy, którzy przygotowani są do pracy z uczniem niepełnosprawnym intelektualnie z współwystępującymi zaburzeniami rozwojowymi tj. niepełnosprawnością ruchową, zaburzeniami narządów zmysłów, m.in. wzroku, słuchu, autyzmem i zespołami genetycznymi. Specjaliści CER TĘCZA udzielają także konsultacji i porad rodzicom naszych uczniów.</p>
                <h3>Główne zalety CER TĘCZA:</h3><img class="img-left img-fluid" src="http://via.placeholder.com/400x300" alt="">
                <ul>
                    <li>nieodpłatny pobyt w placówce</li>
                    <li>bezpłatny transport podopiecznych (od 5 roku życia)</li>
                    <li>ośrodek pracuje 8 godzin dziennie</li>
                    <li>co najmniej 6 godzin pobytu dziecka w ośrodku</li>
                    <li>dodatkowa rehabilitacja dla dzieci z nauczaniem indywidualnym w domu</li>
                    <li>sprzęt i pomoce edukacyjne na najwyższym poziomie</li>
                    <li>nowy budynek z nowoczesnymi technologiami z własną kuchnią i jadalnią</li>
                    <li>bogata oferta dodatkowych zajęć indywidualnych</li>
                    <li>możliwość bezpośredniego dojazdu z Kalisza komunikacją miejską</li>
                    <li>liczne spotkania integracyjne i okolicznościowe dla rodzin</li>
                    <li>pomoc psychologiczna i prawna dla rodziców/opiekunów naszych uczniów</li>
                </ul>
                <h3>Zasady przyjęcia ucznia do CER TĘCZA:</h3>
                <ul>
                    <li>wniosek rodziców o przyjęcie do ośrodka</li>
                    <li>odpowiednie orzeczenie o potrzebie kształcenia specjalnego lub o potrzebie zajęć rewalidacyjno-wychowawczych wydane przez  Poradnię Psychologiczno - Pedagogiczną</li>
                </ul>
                <h3>MISJA OŚRODKA</h3><img class="img-fluid" src="http://via.placeholder.com/1200x900" alt="">
                <p>Misją Ośrodka Rewalidacyjno-Wychowawczego "Centrum Edukacyjno-Rehabilitacyjne TĘCZA" jest:</p>
                <ul>
                    <li>uzyskanie przez wychowanków autonomii, rozumianej jako niezależność, samodzielność i zaradność życiową na miarę ich indywidualnych potrzeb i możliwości rozwojowych;</li>
                    <li>poprawa ogólnego stanu i sprawności psychoruchowej wychowanków lub zapobieganie  ich pogarszaniu;</li>
                    <li>zapewnienie optymalnych warunków do wszechstronnego rozwoju osobowości wychowanka w bezpiecznym i przyjaznym środowisku w oparciu o jego indywidualne możliwości, potrzeby, uzdolnienia i zainteresowania;</li>
                    <li>stwarzanie warunków do efektywnej współpracy z domem rodzinnym wychowanka oraz integracji ze środowiskiem lokalnym;</li>
                    <li>przygotowanie wychowanka do podjęcia nauki na kolejnym etapie kształcenia oraz przygotowania do samodzielnego i prawidłowego funkcjonowania w dorosłym życiu w pełnej integracji ze środowiskiem na miarę jego możliwości.</li>
                </ul>
                <h3>WIZJA ORW "CER TĘCZA"</h3>
                <ul>
                    <li>ORW jest wspólnotą wychowanków, nauczycieli-terapeutów, fizjoterapeutów, pracowników merytorycznych, specjalistów, pracowników obsługi, personelu pomocniczego i rodziców; wszyscy jej członkowie są jednakowo ważni, a ich relacje powinny opierać się na wzajemnym szacunku;</li>
                    <li> dostrzegamy w każdym wychowanku jego ukryte i drobne uzdolnienia, tworzymy dla niego indywidualny program, który będzie stymulował jego rozwój;</li>
                    <li>dostosowujemy wymagania programu, metody i warunki pracy do możliwości każdego wychowanka; podstawą tego działania jest podmiotowość osoby wychowanka i jego rodziny;</li>
                    <li> głównym partnerem pracy z wychowankiem jest rodzina, a nasza placówka jest dla niej ośrodkiem wsparcia;</li>
                    <li>pracownicy ośrodka jako główny cel stawiają sobie dobro wychowanka, czyli dążą do optymalnego jego uspołecznienia;</li>
                    <li>ORW ma umożliwić na każdym etapie kształcenia i wychowania korzystanie z różnych form wsparcia oraz przygotować do  uczestnictwa w życiu kulturalnym i artystycznym poprzez udział w imprezach organizowanych na terenie ośrodka;</li>
                    <li>pracownicy ORW dążą do stworzenia atmosfery, która daje wychowankom poczucie bezpieczeństwa, afirmacji własnej osoby, radość z odnoszonych sukcesów, a rodzicom świadomość pozytywnej roli placówki w rozwoju ich dzieci.</li>
                </ul>
                <ol>
                    <li>ol list test</li>
                    <li>ol list test</li>
                </ol>
                <table>
                    <tr>
                        <th>header</th>
                        <th>header</th>
                        <th>header</th>
                    </tr>
                    <tr>
                        <td>cell</td>
                        <td>cell</td>
                        <td>cell</td>
                    </tr>
                </table>
            </div>
            <div class="col-lg-3 col-md-12">
                <div class="row">
                    @if($node->parent)
                    <div class="col-lg-12 col-md-4 col-sm-12">
                        <ul class="bg-col-2 asidemenu">
                            <li class="title">{{$node->parent->title}}</li>
                            @foreach($node->parent->children as $child)
                                <li class="link @if($child->id == $node->id) active @endif">
                                    <a href="{{ url($child->url->url) }}">{{ $child->title }}</a>
                                {{--@if ($child->children->isNotEmpty())--}}
                                    {{--<ul class="asidemenu">--}}
                                        {{--@foreach($child->children as $child2)--}}
                                            {{--<li class="link">--}}
                                                {{--<a href="{{ url($child2->url->url) }}">{{ $child2->title }}</a></li>--}}
                                        {{--@endforeach--}}
                                    {{--</ul>--}}
                                {{--@endif--}}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="col-lg-12 col-md-4 col-sm-6 d-none d-sm-flex">
                        <div id="newslist">
                            <div class="heading">
                                <h2>Aktualności<a href=""><i class="fa fa-list"></i></a></h2>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="listitem">
                                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                                        <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                                        <div class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nobis dolorum, illum expedita nulla atque et ex saepe porro tenetur, tempore beatae blanditiis neque optio, voluptas consequuntur quo ea rem explicabo. <a href="#">Więcej &raquo;</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-4 col-sm-6 d-none d-sm-flex">
                        <div id="gallerylist">
                            <div class="heading">
                                <h2>Galerie<a href=""><i class="fa fa-image"></i></a></h2>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="listitem">
                                        <div class="picture"><a href="#"><img class="img-fluid" src="http://via.placeholder.com/640x360" alt=""/></a></div>
                                        <div class="title"><a href="#">Lorem ipsum dolor sit amet, consectetur.</a></div>
                                        <div class="details"><span class="date">11.11.2018</span><span class="badge tecza">CER Tęcza</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
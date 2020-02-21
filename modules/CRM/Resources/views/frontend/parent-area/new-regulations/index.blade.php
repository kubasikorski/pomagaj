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
                    <li class="crumb"><h1>Nowy regulamin refundacji kosztów</h1></li>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-9" id="content">
                <h3>Szanowni Państwo,</h3>
                <p>
                    Niniejszym informujemy o zmianie Regulaminu Refundacji Kosztów Podopiecznym Fundacji.<br><br>
                    Zmiany dotyczą dokumentów księgowych (faktur, rachunków), na podstawie których dokonujemy Państwu refundacji wydatków w ramach pomocy społecznej.<br>
                    Poniżej znajduje się zmieniony Regulamin Refundacji Kosztów. Prosimy o zapoznanie się z nim i jego akceptację.<br>
                    Jednocześnie informujemy, iż wraz ze składanym pierwszym wnioskiem o refundacje kosztów po dacie zmiany regulaminu – obowiązkowo należy odesłać podpisane oświadczenie o zapoznaniu się ze zmianami. Oświadczenie automatycznie pojawi się do wydrukowania po zaakceptowaniu niniejszych zasad. Prosimy o jego podpisanie i odesłanie na adres Fundacji.<br>
                    Przypominamy również, iż od 1 stycznia 2020 r. zmieniły się zasady wystawiania faktur do paragonów fiskalnych. W przypadku sprzedaży zarejestrowanej na kasie fiskalnej, sprzedawca wystawi fakturę nabywcy, który posługuje się numerem identyfikacyjnym NIP, tylko w przypadku, gdy ten numer będzie znajdować się na paragonie dokumentującym sprzedaż.<br>
                    Pamiętaj zatem, aby przed wystawianiem paragonu poinformować sprzedawcę, że dokonujesz zakupów na Fundację i podaj numer NIP.<br>
                    <br>
                    Z poważaniem
                    <br>
                    <br>
                    Zarząd Fundacji Dzieciom „POMAGAJ”
                </p>
                <div style="border:1px solid #ccc;width:100%;height:400px;overflow:auto;margin:5px;padding:20px;">
                    <h3 class="text-center">REGULAMIN REFUNDACJI KOSZTÓW W RAMACH POMOCY SPOŁECZNEJ FUNDACJI
                        (tekst jednolity obowiązujący od dnia 01.03.2020 r.)
                    </h3>
                    <p class="text-center">§ 1</p>
                    <ol>
                        <li>Fundacja może ponosić wszelkie koszty bezpośrednio na <strong>pisemny wniosek</strong> Podopiecznych (a  w przypadku osób niepełnoletnich – na pisemny wniosek rodziców/opiekunów prawych)  lub refundować koszty przez nich ponoszone, jeśli są zgodne z treścią POROZUMIENIA i redagowanych apeli oraz odpowiadają obowiązującym wymogom formalnym i merytorycznym wynikającym z ustawy o rachunkowości.</li>
                        <li>Rachunki, faktury i inne dowody potwierdzające poniesione koszty <strong>wyłącznie na rzecz Podopiecznego</strong> mogą być refundowane przez Fundację tylko wówczas, gdy nie budzą wątpliwości pod względem rzetelności i celowości ich wydatkowania. W sytuacji, gdy z dokumentu nie wynika bezpośrednio celowość poniesionych wydatków i ich związek z niepełnosprawnością Podopiecznego - dokumenty <strong>na odwrocie należy opisać, wskazując celowość poniesionych kosztów</strong>.
                        </li>
                        <li>W sytuacjach wątpliwych Fundacja może wnosić o przedłożenie dodatkowych dokumentów potwierdzających zasadność poniesionych kosztów; w takim przypadku wydanie decyzji w zakresie pokrycia przez Fundację poniesionych kosztów zostaje wstrzymane do czasu przedłożenia Fundacji ww. dokumentów.
                        </li>
                        <li><strong>Dokumenty potwierdzające poniesione wydatki muszą zawierać adnotację, iż zostały opłacone. W przypadku zapłaty za dokumenty przelewem - należy załączyć potwierdzenie zapłaty.
                            </strong></li>
                        <li>Fundacja pokrywa koszty poniesione przez Podopiecznych na podstawie oryginałów rachunków, faktur, biletów za przejazdy komunikacją PKP i PKS itp. do wysokości posiadanych środków na subkoncie Podopiecznego. </li>
                        <li><strong>Dokumenty potwierdzające wydatki powinny zawierać następujące dane:</strong>
                        <ol>
                            <li>w przypadku dokumentów, które Fundacja ma opłacić bezpośrednio sprzedawcy - obowiązkowo należy podać informacje:<br>Nabywca: 	Imię i nazwisko podopiecznego, adres
                                <br>
                                Płatnik: 	Fundacja Dzieciom "Pomagaj",
                                Wolica, ul. Radosna 1,
                                62-872 Godziesze Małe,
                                NIP: 6182065303<br>
                                <br>W sytuacji, gdy systemy do wystawiania faktur uniemożliwiają wystawianie danych wg powyższych zasad, możliwe jest podanie pełnych danych Fundacji jako odbiorcy lub w uwagach do dokumentu.
                            </li>
                            <li>w przypadku dokumentów opłaconych bezpośrednio przez Podopiecznych akceptowalne są dokumenty wystawione wg zasad w punkcie 5a lub dokumenty wystawione na Podopiecznego z adnotacją, iż Płatnikiem jest Fundacja. W tym przypadku honorowane są również faktury uproszczone zawierające numer NIP Fundacji, wystawione wg obowiązujących przepisów, z opisem na odwrocie zawierającym dane Podopiecznego. Faktury uproszczone muszą być opłacone bezpośrednio przez Podopiecznego, nie mogą stanowić podstawy do zapłaty przez Fundację bezpośrednio na rzecz sprzedającego.
                            <br><strong>Prosimy zwrócić szczególną uwagę na prawidłowe dane Fundacji i jej dane adresowe, szczególnie nazwę miejscowości i pocztę oraz NIP.
                                </strong>
                            </li>
                        </ol>
                        </li>
                        <li>Fundacja pokrywa koszty mieszczące się w pojęciu <strong>pomocy społecznej</strong> na rzecz Podopiecznego, a więc <u>związane m.in. z przeprowadzaniem operacji, leczeniem, rehabilitacją, zakupem lekarstw i sprzętu medycznego, poprawą bytu materialnego, rozwojem intelektualnym, psychicznym i fizycznym Podopiecznego, zalecanym przez kompetentne w tym zakresie osoby</u> (lekarz, terapeuta, instruktor itp.)</li>
                        <li>Jednorazowa łączna kwota do refundacji nie powinna być mniejsza niż 100,00 zł.</li>
                        <li>Fundacja dokona starań, by refundacja kosztów nastąpiła w ciągu 14 dni, licząc od dnia otrzymania przez Fundację dokumentu potwierdzającego wydatkowanie środków, zgodnie z powyższymi punktami regulaminu.</li>
                    </ol>
                    <p class="text-center">§ 2</p>
                    <ol>
                        <li>Fundacja nie wykonuje żadnych operacji finansowych na subkoncie, jeśli rachunki przysłane do Fundacji dotyczą zadłużeń Podopiecznego wobec Skarbu Państwa (podatki, składki ZUS, KRUS itp.) i innych wierzycieli, chyba że inaczej postanowi właściwy sąd .
                        </li>
                    </ol>
                </div>
                <br><br>
                <a href="{{route('frontend.parent-area.new-regulations-accept', ['pl'])}}" class="btn btn-primary">Rozumiem, przyjmuję do wiadomości i akceptuję</a> <a class="btn btn-danger" href="{{route('frontend.logout',['pl'])}}">Nie zgadzam się</a>
                <br><br>
            </div>
            <div class="col-lg-3 col-md-12">
                @include('crm::frontend.parent-area.rightnav',['active'=>'index'])
            </div>
        </div>
    </div>
@endsection
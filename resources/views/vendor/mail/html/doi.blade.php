@component('vendor.mail.html.layout-doi')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            {{ config('app.name') }}
        @endcomponent
    @endslot

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        @slot('subcopy')
            @component('mail::subcopy')
                {{ $subcopy }}
            @endcomponent
        @endslot
    @endisset

    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            Twój adres i dane osobowe będą bezpieczne w naszej bazie danych.<br>
            Nie przekazujemy tych informacji innym firmom czy osobom niepowołanym.<br>
            <br>
            W każdej chwili możesz też wypisać się z listy klikając w link rezygnacji.
        @endcomponent
    @endslot
@endcomponent

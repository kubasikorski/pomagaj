@component('vendor.mail.html.doi')

Dzień dobry,<br>
Dziękujemy za zainteresowanie naszym newsletterem.<br>
Musimy potwierdzić Twój adres mailowy, abyś był na bieżąco<br>
z najnowszymi informacjami i  wydarzeniami.<br>
<br>
Wystarczy jedno kliknięcie.<br>
<br>
@component('mail::button', ['url' => route('frontend.newsletter.confirm',$token)])
Potwierdź teraz
@endcomponent

@endcomponent
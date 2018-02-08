@component('mail::message')

#@gt('Formularz kontaktowy')

@gt('Imię')<br><strong>{{ $form['first_name'] }}</strong>

@gt('Nazwisko')<br><strong>{{ $form['last_name'] }}</strong>

@gt('E-mail')<br><strong>{{ $form['email'] }}</strong>

@gt('Telefon')<br><strong>{{ $form['phone'] }}</strong>

@gt('Wiadomość')<br><strong>{!! nl2br($form['message']) !!}</strong>

@endcomponent
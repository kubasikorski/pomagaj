@if(session('sent') == true)
    <div class="alert alert-success">
        @gt('Wiadomość została wysłana.')
    </div>
@endif

<form action="{{ route('frontend.content.type.contact-form', $lang) }}" id="contact-form" method="post">
    {{ csrf_field() }}
    {{ method_field('post') }}

    @if($errors->first('g-recaptcha-response'))
        <div class="alert alert-danger" role="alert">
            {{ $errors->first('g-recaptcha-response') }}
        </div>
    @endif
    <div class="row">
        <div class="col-md-6">
            <div class="form-group{{ $errors->has('first_name') ? ' has-error' : '' }}">
                <label for="first_name" class="required">@gt('Imię')</label>
                <input type="text" name="first_name" required value="{{ old('first_name') }}" id="first_name"
                       class="form-control @if($errors->first('first_name')) is-invalid @endif">
                @if ($errors->has('first_name'))
                    <div class="invalid-feedback">{{ $errors->first('first_name') }}</div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group{{ $errors->has('last_name') ? ' has-error' : '' }}">
                <label for="last_name">@gt('Nazwisko')</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" id="last_name" class="form-control @if($errors->first('last_name')) is-invalid @endif">
                @if ($errors->has('last_name'))
                    <div class="invalid-feedback">{{ $errors->first('last_name') }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                <label for="email" class="required">@gt('E-mail')</label>
                <input type="email" name="email" required value="{{ old('email') }}" id="email" class="form-control @if($errors->first('email')) is-invalid @endif">
                @if ($errors->has('email'))
                    <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group{{ $errors->has('phone') ? ' has-error' : '' }}">
                <label for="phone">@gt('Telefon')</label>
                <input type="text" name="phone" value="{{ old('phone') }}" id="phone" class="form-control">
                @if ($errors->has('phone'))
                    <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="form-group{{ $errors->has('message') ? ' has-error' : '' }}">
        <label for="message" class="required">@gt('Wiadomość')</label>
        <textarea name="message" id="message" required class="form-control @if($errors->first('message')) is-invalid @endif">{{ old('message') }}</textarea>
        @if ($errors->has('message'))
            <div class="invalid-feedback">{{ $errors->first('message') }}</div>
        @endif
    </div>

    <p>
        <button class="btn btn-primary g-recaptcha" data-sitekey="{{config('services.recaptcha.key')}}"
                data-callback='onSubmit'
                data-action='submit'>@gt('Wyślij')
        </button>
    </p>
</form>
@section('js')
    <script>
        function onSubmit(token) {
            document.getElementById("contact-form").submit();
        }
    </script>
@endsection
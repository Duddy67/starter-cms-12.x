<div class="position-relative">
    @include('themes.codalia.partials.flash-message')
    <form action="{{ route('contact.store') }}" method="post" id="form" role="form" class="php-email-form">
        <div class="row">
            <div class="col-md-6 form-group">
                <input type="text" name="name" class="form-control" id="name" placeholder="Nom ou Société" required>
                <div class="text-danger" id="nameError"></div>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
                <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                <div class="text-danger" id="emailError"></div>
            </div>
        </div>
        <div class="form-group mt-3">
            <!--<input type="text" class="form-control" name="object" id="object" placeholder="Objet" required>-->
            <select  class="form-control" name="object" id="object">
                <option value="">- Selectionnez un sujet -</option>
                <option value="site_vitrine">Site vitrine</option>
                <option value="site_ecommerce">Site E-commerce</option>
                <option value="refonte_site">Refonte de site</option>
                <option value="developpement">Développement</option>
                <option value="autre">Autre</option>
            </select>
            <div class="text-danger" id="objectError"></div>
        </div>
        <div class="form-group mt-3">
            <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
            <div class="text-danger" id="messageError"></div>
        </div>
        <div class="form-group my-3">
            <div class=" g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                 @if ($errors->has('g-recaptcha-response'))
                      <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                 @endif
            <div class="text-danger" id="g-recaptcha-responseError"></div>
        </div>
        <div class="text-center"><button class="btn btn-success" id="submit" type="button">Envoyer</button></div>
        <input type="hidden" name="_page" value="{{ $page['name'] }}">
    </form>

    <div class="ajax-progress d-none" id="ajax-progress">
        <img src="{{ asset('/images/progress-icon.gif') }}" class="progress-icon" alt="Traitement en cours" style="top:20%;" />
    </div>
</div>

@push ('scripts')
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="{{ asset('/vendor/codalia/c.ajax.js') }}"></script>
    <script src="{{ asset('/js/contact.js') }}"></script>
@endpush

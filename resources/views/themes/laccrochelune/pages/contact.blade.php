<div class="position-relative container">
        <div class="row">
            @if ($category->settings['show_name'])
                <h3 class="section-title">{{ $category->name }}</h3>
            @endif

            @if ($category->settings['show_description'])
                <div class="col-12 category-text">{!! $category->description !!}</div>
            @endif

            <div class="col-8">
                @if ($category->settings['show_image'] && $category->image)
                    <img class="post-image img-fluid" src="{{ url('/').$category->image->getThumbnailUrl() }}" >
                @endif
            </div>
        </div>
    @include('themes.laccrochelune.partials.flash-message')
    <form action="{{ route('contact.store') }}" method="post" id="form" role="form" class="php-email-form">
        @csrf
        <div class="row">
            <div class="col-md-6 form-group">
                <input type="text" name="name" class="form-control" id="name" placeholder="Nom" required>
                <div class="text-danger" id="nameError"></div>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
                <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                <div class="text-danger" id="emailError"></div>
            </div>
        </div>
        <div class="form-group mt-3">
            <input type="text" class="form-control" name="object" id="object" placeholder="Sujet" required>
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
        <img src="{{ asset('/images/progress-icon.gif') }}" class="progress-icon" style="top:20%;" />
    </div>
</div>

@push ('scripts')
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="{{ asset('/vendor/codalia/c.ajax.js') }}"></script>
    <script src="{{ asset('/js/contact.js') }}"></script>
@endpush

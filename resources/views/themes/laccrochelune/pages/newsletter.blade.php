<div class="position-relative">

    <section id="newsletter" class="container mt-4">
	@include('themes.starter.partials.flash-message')
	@if (isset($category))
	    <div class="row">
		<p class="section-title">{{ $category->name }}</p>
		<div class="col-12 category-text">
		    {!! $category->description !!}
		</div>
	    </div>
	@endif

	@if (!Session::has('success'))
	    <form action="{{ route('subscribe') }}" method="post" id="form" role="form" class="php-email-form">
		@csrf
		<div class="row">
		    <div class="col-md-6 form-group mt-3 mt-md-0">
			<input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" placeholder="{{ __('labels.generic.your_email') }}" required>
			<div class="text-danger" id="emailError">
			    @if ($errors->any())
				@foreach ($errors->all() as $error)
				    <span>{{ $error }}</span>
				@endforeach
			    @endif
			</div>
		    </div>
		</div>
		<div class="form-group my-3">
		    <div class=" g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
			 @if ($errors->has('g-recaptcha-response'))
			      <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
			 @endif
		    <div class="text-danger" id="g-recaptcha-responseError"></div>
		</div>
		<div class="mt-3 col-md-6">
		    <input class="btn btn-success me-5" type="submit" value="S'abonner"> 
		    <a href="{{ url('/unsubscribe') }}" class="float-end">Se désabonner</a>
		</div>
		<input type="hidden" name="_page" value="{{ $page['name'] }}">
	    </form>
	@endif
    </section>
</div>

@push ('scripts')
    <script src='https://www.google.com/recaptcha/api.js'></script>
@endpush

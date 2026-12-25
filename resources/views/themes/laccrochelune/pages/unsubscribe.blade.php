<div class="position-relative ms-5 mb-5 pt-4">

    <section id="unsubscribe" class="container mt-4">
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
	    <form action="{{ route('unsubscribe') }}" method="post" id="form" role="form" class="php-email-form">
		@csrf
		<div class="row">
		    <div class="col-md-6 form-group mt-3 mt-md-0">
			<input type="email" class="form-control" name="email" value="{{ old('email') }}" id="email" placeholder="{{ __('labels.generic.your_email') }}" required>
			<div class="text-danger" id="emailError">
			    @if ($errors->any())
				@foreach ($errors->all() as $error)
				    <span>{{ $error }}</span>
				@endforeach
			    @endif
			</div>
		    </div>
		</div>
		<div class="mt-3">
		    <input class="btn btn-success" type="submit" value="Se désabonner">
		</div>
		<input type="hidden" name="_page" value="{{ $page['name'] }}">
	    </form>
	@endif
    </section>
</div>

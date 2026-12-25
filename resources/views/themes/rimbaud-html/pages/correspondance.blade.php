@if (isset($page['sub-page']))
     @include ('themes.rimbaud-html.pages.'.$page['name'].'.'.$page['sub-page'])
@else
    <section id="quote" class="container mt-4">
	<div class="row">
	   <div class="col-lg-8">
	       <p class="lead quote mb-1"><strong>{!! $category->getExtraFieldByAlias('quote') !!}</strong></p>
	       <p class="small">{!! $category->getExtraFieldByAlias('quote_reference') !!}</p>
	   </div>
       </div>
    </section>

    <section id="correspondance" class="container mt-4">
	@php $items = $posts->filterPostsByCategories(['correspondance'], ['lettres']); @endphp
	@foreach ($items as $i => $post)
	    <div class="row mb-5">
		@if ($i % 2 !== 0)
		    <div class="col-lg-5">
			@if (isset($post->image))
			    <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
			@endif
		    </div>
		@endif

		<div class="col-lg-7">
		    <h2 class="">{{ $post->title }}</h2>
		    {!! $post->content !!}
		</div>

		@if ($i % 2 === 0)
		    <div class="col-lg-5">
			@if (isset($post->image))
			    <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
			@endif
		    </div>
		@endif
	    </div>
	@endforeach
    </section>

    <section id="lettres" class="container mb-5">
	<div class="row">
	    <div class="col-lg-6 section-title">
		 <h2>{{ $category->getExtraFieldByAlias('section_title') }}</h2>
		 <p>{{ $category->getExtraFieldByAlias('section_text') }}</p>
	     </div>
       </div>

	@php $items = $posts->filterPostsByAllCategories(['correspondance', 'lettres']); @endphp
	<div class="row">
	@foreach ($items as $i => $post)
	    <div class="col-lg-3 col-md-4 mt-4 text-center">
		<div class="icon-box">
		    <i class="ri-store-line" style="color: #ffbb2c;"></i>
		    <h3><a href="{{ url('/').'/'.$category->slug.'/'.$post->id.'/'.$post->slug }}">{{ $post->title }}</a></h3>
		</div>
	    </div>
	@endforeach
	</div>
    </section>

    @include('themes.rimbaud-html.partials.site.button-top')
    </div>
@endif

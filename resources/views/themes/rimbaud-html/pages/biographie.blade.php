@if (isset($page['sub-page']))
     @include ('themes.rimbaud-html.pages.'.$page['name'].'.'.$page['sub-page'])
@else
    <section id="quote" class="container mt-4">
	<div class="row">
	   <div class="col-lg-12">
	       <p class="lead quote mb-1"><strong>{!! $category->getExtraFieldByAlias('quote') !!}</strong></p>
	       <p class="small">{!! $category->getExtraFieldByAlias('quote_reference') !!}</p>
	   </div>
       </div>
    </section>

    <section id="histoire" class="container mt-4">
	<div class="row">
	    <div class="col-lg-8 section-title">
		 <h2>{{ $category->getExtraFieldByAlias('section_title') }}</h2>
		 <p>{{ $category->getExtraFieldByAlias('section_text') }}</p>
	     </div>
	</div>

	<div class="row">
	    @if (isset($posts))
		@php $items = $posts->filterPostsBySlug(['le-poete-de-sept-ans', 'une-saison-en-enfer', 'depart']) @endphp
		@foreach ($items as $post)
		<div class="col-lg-4 bio-col">
		    <h2 class="text-center">{{ $post->title }}</h2>
		    {!! $post->excerpt !!}
		    <div class="d-flex aligns-items-center justify-content-center">
			@if (isset($post->image))
			    <img src="{{ url('/').$post->image->getUrl() }}"  width="240" height="240" class="rounded-circle image-thumbnail" alt="{{ $post->alt_img }}">
			@endif
		    </div>
		    <div class="d-flex aligns-items-center justify-content-center">
		      <p class="mt-4"><a class="btn btn-secondary" title="{{ $post->title }}" href="{{ url('/').'/'.$category->slug.'/'.$post->id.'/'.$post->slug }}">En savoir plus &raquo;</a></p>
		    </div>
		</div><!-- /.col-lg-4 -->
		@endforeach
	    @endif
	</div>

	<div class="container my-5">
	    <hr class="hr">
	</div>

	<div class="row">
	    @if (isset($posts))
		@php $items = $posts->filterPostsBySlug(['chronologie', 'index']) @endphp
		@foreach ($items as $post)
		<div class="col-lg-6">
		    <h2 class="text-center">{{ $post->title }}</h2>
		    {!! $post->excerpt !!}
		    <div class="d-flex aligns-items-center justify-content-center">
			@if (isset($post->image))
			    <img src="{{ url('/').$post->image->getUrl() }}"  width="240" height="240" class="rounded-circle img-thumbnail" alt="{{ $post->alt_img }}">
			@endif
		    </div>
		    <div class="d-flex aligns-items-center justify-content-center">
		      <p class="mt-4"><a class="btn btn-secondary" title="{{ $post->title }}" href="{{ url('/').'/'.$category->slug.'/'.$post->id.'/'.$post->slug }}">En savoir plus &raquo;</a></p>
		    </div>
		</div><!-- /.col-lg-4 -->
		@endforeach
	    @endif
	</div>
    </section>

    @include('themes.rimbaud-html.partials.site.button-top')
    </div>
@endif

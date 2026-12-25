@if (isset($page['sub-page']))
     @include ('themes.codalia.pages.'.$page['name'].'.'.$page['sub-page'])
@else
    <section id="blog" class="container mt-4">
	<div class="row blog-presentation">
	    {!! $category->description !!}
	</div>

	@foreach ($posts as $i => $post)
	    <div class="row mt-4">
		<div class="col-lg-10 section">
		    <h2 class="blog-title"><a href="{{ url('/').'/'.$category->slug.'/'.$post->id.'/'.$post->slug }}">{{ $post->title }}</a></h2>
		    <span class="update-date">Créé le: @date ($post->created_at->tz($page['timezone']))</span>
		</div>
	    </div>

	    <div class="row mb-5">
		<div class="col-lg-2 col-xxl-1">
		    @if (isset($post->image))
			<img src="{{ url('/').$post->image->getThumbnailUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
		    @endif
		</div>

		<div class="col-lg-10 col-xxl-11">
		    {!! $post->excerpt !!}
		    <p class="mt-4"><a class="btn btn-secondary" title="{{ $post->title }}" href="{{ url('/').'/'.$category->slug.'/'.$post->id.'/'.$post->slug
		    }}">Lire la suite &raquo;</a></p>
		</div>

	    </div>
	    <hr>
	@endforeach
    </section>
@endif


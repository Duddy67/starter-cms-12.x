<section id="sites" class="container mt-4">
    <div class="row">
	<div class="col-lg-10 section display-6">
	     <h1 class="section-title post-title">{{ $post->title }}</h1>
	     <span class="update-date">Créé le: @date ($post->created_at->tz($page['timezone']))</span>
	</div>
	<div class="col-lg-2">
	      <p class="mt-4"><a class="btn btn-secondary float-end" title="{{ $post->title }}" href="{{ route('site.index', array_merge($query, ['pages' => $page['name']])) }}">&laquo; Retour</a></p>
	</div>
    </div>

    <div class="row mb-5">
	<div class="col-lg-4 col-xxl-3">
	    @if (isset($post->image))
		<img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
	    @endif
	</div>

	<div class="col-lg-8 col-xxl-9">
	    {!! $post->content !!}
	</div>
    </div>
</section>


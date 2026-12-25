<!--<li>-->
    @php $color = ($color < count($colors)) ? $color : 0; @endphp

    <h2 class="h3"><a href="{{ url($post->getUrl()) }}" class="green">{{ $post->title }}</a><i class="fa-solid fa-puzzle-piece {{ $colors[$color] }} ms-3"></i></h2>

    <div class="row mb-4">
	@if ($post->settings['show_created_at'])
            <div class="col-lg-2 col-md-12 date">
                @date ($post->created_at->tz($page['timezone']), 'd M Y')<i class="fa-solid fa-calendar-days light-green ms-2"></i>
            </div>
	@endif
    </div>

    <div class="row mb-4">
	@if ($category->settings['show_post_image'] && $post->image)
            <div class="col-lg-2 col-md-12">
                <img class="post-image img-fluid rounded" src="{{ url('/').$post->image->getUrl() }}" >
            </div>
	@endif

	@if ($category->settings['show_post_excerpt'])
            <div class="col-lg-10 col-md-12">
	    {!! $post->excerpt !!}
                    <a class="btn btn-secondary float-end" title="" href="{{  url($post->getUrl()) }}">En savoir plus &raquo;</a>
            </div>
	@else
            <div class="col-lg-10 col-md-12">
	    {!! $post->content !!}
            </div>
	@endif

        @if ($post->getExtraFieldByAlias('translations'))
            <span>Translations: </span>{{ $post->getExtraFieldByAlias('translations') }}
	@endif
    </div>

    @if ($category->settings['show_post_categories'])
	<p class="categories">
	    <h3 class="h6">Categories</h3>
	    @foreach ($post->categories as $category)
		<a href="{{ url('/'.$segments['posts'].$category->getUrl()) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true">{{ $category->name }}</a>
	    @endforeach
	</p>
    @endif
<!--</li>-->

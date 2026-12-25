<div class="col-md-6 col-lg-4">
    <div class="card card-hover mb-4 h-100">
	@if ($category->settings['show_post_image'] && $post->image)
            <a href="{{ route('site.show', array_merge($query, ['pages' => $page['name'], 'id' => $post->id, 'slug' => $post->slug])) }}">
            <img class="card-img-top" src="{{ url('/').$post->image->getUrl() }}" alt="{{ $post->alt_img }}"></a>
	@endif

        <div class="card-body">
            <h2 class="song-title"><a href="{{ route('site.show', array_merge($query, ['pages' => $page['name'], 'id' => $post->id, 'slug' => $post->slug])) }}">{{ $post->title }}</a></h2>
            @if ($category->settings['show_post_excerpt'])
                {!! $post->excerpt !!}
            @endif

            @if ($post->getExtraFieldByAlias('translations'))
                <span>Translations: </span>{{ $post->getExtraFieldByAlias('translations') }}
            @endif
        </div>
        <div class="card-footer">
            <p class="play-song-btn d-flex justify-content-center">
                <a class="btn btn-secondary" title="{{ $post->title }}" href="{{ route('site.show', array_merge($query, ['pages' => $page['name'], 'id' => $post->id, 'slug' => $post->slug])) }}">Lire &raquo;</a>
            </p>
        </div>
    </div>
</div>

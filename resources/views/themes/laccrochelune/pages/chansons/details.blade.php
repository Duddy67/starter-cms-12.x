<div class="container">
    <div class="row">
        <div class="col-lg-6">
            <h1 class="h2 song-title">{{ $post->title }}</h1>

            @php $audioFile = ($post->getExtraFieldByAlias('audio_file')) ? $post->getExtraFieldByAlias('audio_file') : ''; @endphp

            <div class="row">
                <div class="col-12 col-sm-8">
                    <audio controls controlsList="nodownload" src="{{ asset('storage/audio/'.$audioFile) }}"></audio>
                </div>
                <div class="col-12 col-sm-4">
                    @php $parameters = (isset($query['page'])) ? ['pages' => $page['name'], 'page' => $query['page']] : ['pages' => $page['name']]; @endphp
                    <a class="btn btn-secondary mt-2" href="{{ route('site.index', $parameters) }}">&laquo; Chansons</a>
                </div>
            </div>

	    @if ($post->settings['show_share_button'])
		<button type="button" class="btn btn-success share-button" data-bs-toggle="modal" data-bs-target="#shareModal">
		    @lang ('labels.generic.share') <i class="bi-share" aria-hidden="true"></i>
		</button>
		<!-- Modal -->
		@include('themes.starter.partials.post.share')
	    @endif

            <div class="content mt-3">
                {!! $post->content !!}
            </div>

            @php $credits = ($post->getExtraFieldByAlias('credits')) ? $post->getExtraFieldByAlias('credits') : ''; @endphp
            <div class="credits">
                {!! $credits !!}
            </div>
        </div>

        <div class="col-lg-6 pt-lg-0 pt-3">
            @if ($post->settings['show_created_at'])
                <div>@date ($post->created_at->tz($page['timezone']))</div>
            @endif

            @if ($post->settings['show_image'] && $post->image)
                <img class="post-image img-fluid rounded mb-md-4" src="{{ url('/').$post->image->getUrl() }}" alt="{{ $post->alt_img }}">
            @endif

            @if ($post->settings['show_excerpt'])
                <div class="blockquote quoting-detail">
                    {!! $post->excerpt !!}
                </div>
            @endif
        </div>
        <div class="col-lg-12 pt-lg-4 pt-2">
	    <a class="btn btn-primary" href="{{ url('/newsletter') }}">
	        S'abonner à la newsletter
	    </a>
        </div>

	@php $bandcampUrl = ($post->getExtraFieldByAlias('bandcamp_url')) ?  $post->getExtraFieldByAlias('bandcamp_url') : ''; @endphp

	@if ($bandcampUrl)
	    <div class="col-lg-12 pt-lg-4 pt-2">
		<a class="btn btn-secondary" target="_blank" href="{{ url($bandcampUrl) }}">
		Acheter sur Bandcamp <i class="fa fa-bandcamp" aria-hidden="true"></i>
		</a>
	    </div>
        @endif
    </div>
</div>


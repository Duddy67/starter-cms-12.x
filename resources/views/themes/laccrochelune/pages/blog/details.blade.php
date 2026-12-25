<div class="container">

<div class="row mb-3">
    <div class="col-12 col-lg-10">
        <h1 class="h2 blog-title">{{ $post->title }}</h1>
    </div>
    <div class="col-12 col-lg-2">
        <a class="btn btn-secondary mt-2" href="{{ route('site.index', ['pages' => $page['name']]) }}">&laquo; Blog</a>
    </div>
</div>

@if ($post->settings['show_owner'] || $post->settings['show_created_at'])
<div class="row mb-2">
    <div class="col-12 col-lg-6">
	@if ($post->settings['show_owner'])
	    Créé par: <b>{{ $post->owner_name }}</b>
	@endif

	@if ($post->settings['show_created_at'])
	    &nbsp;le: <i>{{ $post->created_at->tz($page['timezone'])->format('d M Y') }}</i>
	@endif

	@if ($post->settings['show_updated_at'])
	    &nbsp; - &nbsp;Mis à jour le: <i>{{ $post->updated_at->tz($page['timezone'])->format('d M Y') }}</i>
	@endif
    </div>
</div>
@endif

@if ($post->settings['show_share_button'])
    <button type="button" class="btn btn-success share-button mb-2" data-bs-toggle="modal" data-bs-target="#shareModal">
	@lang ('labels.generic.share') <i class="bi-share" aria-hidden="true"></i>
    </button>
    <!-- Modal -->
    @include('themes.starter.partials.post.share')
@endif

@php $count = $limit = 0; @endphp
@foreach ($post->layoutItems as $key => $item)
    @if ($count == 0)
        <div class="row mb-4">
    @endif

    @if ($item->type == 'group_start')
        @if (!empty($item->data['groups_in_row']))
           @php $limit = $item->data['groups_in_row']; @endphp
        @endif
        <div class="{{ $item->data['class'] }}">
    @endif

    @if ($item->type == 'group_end')
        </div>

        @if ($count == $limit)
            </div>
            @php $count = 0; @endphp
        @endif

        @continue
    @endif

    @if ($item->type == 'title')
        <h3>{{ $item->text }}</h3>
        @continue
    @endif

    @if ($item->type == 'text_block')
        {!! $item->text !!}
        @continue
    @endif

    @if ($item->type== 'image')
        <img class="rounded img-fluid" src="{{ url('/').$item->data['url'] }}" alt="{{ $item->text }}">
        @continue
    @endif

    @php $count++; @endphp
@endforeach

<div class="col-lg-12 pt-lg-4 pt-sm-2">
    <a class="btn btn-primary" href="{{ url('/newsletter') }}">
	S'abonner à la newsletter
    </a>
</div>

@if ($post->settings['show_categories'] && count($post->categories))
    <p class="categories">
        <h6>Categories</h6>
        @foreach ($post->categories as $category)
            <a href="{{ url('/'.$segments['posts'].$category->getUrl()) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true">{{ $category->name }}</a>
        @endforeach
    </p>
@endif

@if ($post->settings['allow_comments'])
    @include('themes.laccrochelune.partials.post.comments')
@endif
</div>


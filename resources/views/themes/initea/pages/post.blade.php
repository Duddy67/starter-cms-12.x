@if ($post->layoutItems()->exists())
    @include('themes.initea.pages.'.$post->page)
@else
    <div class="container puzzle-background">
        <h2 class="h2 green">{{ $post->title }}<i class="fa-solid fa-puzzle-piece light-orange ms-2"></i></h2>
        @php $cat = $post->getMainCategory(); @endphp

        @if ($post->settings['show_created_at'])
            <div class="row mb-5">
                <div class="col-lg-2 col-md-12 date">
                    @date ($post->created_at->tz($page['timezone']), 'd M Y')<i class="fa-solid fa-calendar-days light-green ms-2"></i>
                </div>
                <div class="col-lg-10 col-md-12">
                    <a class="btn btn-secondary float-end" title="" href="{{ route('posts.categories', [$cat->id, $cat->slug]) }}">Voir toutes les news</a>
                </div>
            </div>
        @endif

        @if ($post->settings['show_owner'])
            <div class="row mb-2">
                <div class="col-12">{{ $post->owner_name }}</div>
            </div>
        @endif

        @if ($post->settings['show_excerpt'])
            <div class="row excerpt">
                <div class="col-12">{!! $post->excerpt !!}</div>
            </div>
        @endif

        <div class="row content">
            @if ($post->settings['show_image'] && $post->image)
                <div class="col-lg-4 col-md-12">
                    <img class="post-image img-fluid rounded" src="{{ url('/').$post->image->getUrl() }}" >
                </div>
            @endif

            <div class="col-lg-8 col-md-12">
                {!! $post->content !!}
            </div>

            @if ($post->getExtraFieldByAlias('translations'))
                <span>Translations: </span>{{ $post->getExtraFieldByAlias('translations') }}
            @endif
        </div>

        @if ($post->settings['show_categories'] && count($post->categories))
            <p class="categories">
                <h3>Categories</h3>
                @foreach ($post->categories as $category)
                    <a href="{{ url('/'.$segments['posts'].$category->getUrl()) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true">{{ $category->name }}</a>
                @endforeach
            </p>
        @endif

        @if ($post->settings['allow_comments'])
            @include('themes.initea.partials.post.comments')
        @endif
    </div>
@endif


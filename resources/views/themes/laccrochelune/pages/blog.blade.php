@if (isset($page['sub-page']))
    @include ('themes.laccrochelune.pages.'.$page['name'].'.'.$page['sub-page'])
@else
    <section id="blog" class="container mt-4">
        <div class="row">
            @if ($category->settings['show_name'])
                <h1 class="section-title">{{ $category->name }}</h1>
            @endif

            @if ($category->settings['show_description'])
                <div class="col-12 category-text">{!! $category->description !!}</div>
            @endif

            <div class="col-8">
                @if ($category->settings['show_image'] && $category->image)
                    <img class="post-image img-fluid" src="{{ url('/').$category->image->getThumbnailUrl() }}" >
                @endif
            </div>
        </div>

        @if ($category->settings['show_search'])
            <div class="card shadow-sm">
                <div class="card-body">
                    @include('themes.laccrochelune.partials.'.$page['name'].'.filters')
                </div>
            </div>
        @endif

        <div class="row g-4 px-4 mt-4">
            @if (count($posts))
                @foreach ($posts as $post)
                    @include ('themes.laccrochelune.partials.'.$page['name'].'.post')
                @endforeach
            @else
                <div>No post</div>
            @endif
        </div>

        @if (!empty($category->settings['posts_per_page']))
            <x-pagination :items=$posts />
        @endif


        @if ($category->getExtraFieldByAlias('library'))
            <span>Library: </span>{{ $category->getExtraFieldByAlias('library') }}
        @endif

        @if ($category->settings['show_subcategories'])
            @include ('themes.laccrochelune.partials.post.subcategories')
        @endif

        @push ('scripts')
            <script type="text/javascript" src="{{ $public }}/js/post/category.js"></script>
        @endpush
    </section>
@endif


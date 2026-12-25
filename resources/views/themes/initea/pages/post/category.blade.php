<div class="container puzzle-background">
    @if ($category->settings['show_name'])
        <h3 class="pb-2">{{ $category->name }}</h3>
    @endif

    @if ($category->settings['show_description'])
        <div>{!! $category->description !!}</div>
    @endif

    @if ($category->settings['show_image'] && $category->image)
        <img class="post-image img-fluid" src="{{ url('/').$category->image->getThumbnailUrl() }}" >
    @endif

    @if ($category->settings['show_search'])
        <div class="card mb-4">
            <div class="card-body">
                @include('themes.initea.partials.filters')
            </div>
        </div>
    @endif

    <!--<ul class="post-list pt-4">-->
        @if (count($posts))
            @php $colors = ['green', 'light-orange', 'light-green', 'yellow']; @endphp
            @php $color = 0; @endphp

            @foreach ($posts as $post)
                @include ('themes.initea.partials.post', $colors)
                @php $color++; @endphp
            @endforeach
        @else
            <div class="col-12">No post</div>
        @endif
    <!--</ul>-->

    <x-pagination :items=$posts />


    @if ($category->getExtraFieldByAlias('library'))
        <span>Library: </span>{{ $category->getExtraFieldByAlias('library') }}
    @endif

    @if ($category->settings['show_subcategories'])
        @include ('themes.initea.partials.post.subcategories')
    @endif
</div>

@push ('scripts')
    <script type="text/javascript" src="{{ $public }}/js/post/category.js"></script>
@endpush

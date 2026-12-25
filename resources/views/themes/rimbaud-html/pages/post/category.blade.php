@if ($category->settings['show_name'])
    <h3 class="pb-2">{{ $category->name }}</h3>
@endif

@if ($category->settings['show_description'])
    <div>{!! $category->description !!}</div>
@endif

@if ($category->settings['show_search'])
    <div class="card">
	<div class="card-body">
	    @include('themes.rimbaud-html.partials.filters')
	</div>
    </div>
@endif

<ul class="post-list pt-4">
    @if (count($posts))
	@foreach ($posts as $post)
	    @include ('themes.rimbaud-html.partials.post')
	@endforeach
    @else
	<div>No post</div>
    @endif
</ul>

<x-pagination :items=$posts />

@if ($category->settings['show_subcategories'])
    @include ('themes.rimbaud-html.partials.post.subcategories')
@endif

@push ('scripts')
    <script type="text/javascript" src="{{ $public }}/js/post/category.js"></script>
@endpush

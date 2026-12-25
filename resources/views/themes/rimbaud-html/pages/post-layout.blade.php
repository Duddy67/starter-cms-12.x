<section id="quote" class="container mt-4">
    <div class="row">
       <div class="col-lg-12">
           <p class="lead quote mb-1"><strong>{!! $post->getExtraFieldByAlias('quote') !!}</strong></p>
           <p class="small">{!! $post->getExtraFieldByAlias('quote_reference') !!}</p>
       </div>
   </div>
</section>

<section class="container mt-4">
    <div class="row">
        <div class="col-lg-12">
            <p class="float-end mt-0 mb-2 me-3"><a class="btn btn-secondary px-5" href="{{
	      route('site.index', ['pages' => $category->slug]) }}#histoire">Retour</a></p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <h1 class="h2 mb-5">{{ $post->title }}</h1>
        </div>
    </div>

    @php $count = $limit = 0; @endphp
    @foreach ($post->layoutItems as $key => $item)
	@if ($count == 0)
	    <div class="row mb-5">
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

    @include('themes.rimbaud-html.partials.site.button-top')
</section>

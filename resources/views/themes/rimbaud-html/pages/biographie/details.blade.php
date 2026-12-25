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
            <p class="float-end mt-0 mb-2 me-3"><a class="btn btn-secondary px-5" href="{{ route('site.index', ['pages' => $page['name']]) }}#histoire">Retour</a></p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <h1 class="h2 mb-5">{{ $post->title }}</h1>
        </div>
    </div>

    {!! $post->content !!}

    @if ($post->slug != 'index')
        @include('themes.rimbaud-html.partials.site.button-top')
    @endif
</section>

@if ($post->slug == 'index')
    <section class="container mt-4">
    @if ($category = $post->categories->where('slug', 'index')->first())
        @php $posts = $category->getItemCollection(request()); @endphp
          <table class="table table-striped">
          <tbody>
          @php $i = 0; @endphp
          @foreach ($posts as $post)
              @if ($post->slug == 'index')
                  @continue
              @endif

              @if ($i % 2 === 0)
                  <tr>
              @endif

              <td><a href="#{{ $post->slug }}">{{ $post->title }}</a></td>

              @if ($i % 2 !== 0)
                  </tr>
              @endif
              @php $i++; @endphp
          @endforeach
          </tbody>
          </table>
    @endif
    </section>

    <section class="container mt-5">
    @if ($category = $post->categories->where('slug', 'index')->first())
        @php $posts = $category->getItemCollection(request()); @endphp
        @foreach ($posts as $i => $post)
            @if ($post->slug == 'index')
                @continue
            @endif

	    <div class="row mb-5" id="{{ $post->slug }}">
		@php $lg = (isset($post->image)) ? '10' : '12'; @endphp
		@if ($i % 2 !== 0 && isset($post->image))
		    <div class="col-lg-2">
			<img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
		    </div>
		@endif

		<div class="col-lg-{{ $lg }}">
		    <h2 class="">{{ $post->title }}</h2>
		    {!! $post->content !!}
		</div>

		@if ($i % 2 === 0 && isset($post->image))
		    <div class="col-lg-2">
			<img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
		    </div>
		@endif
	    </div>
            @include('themes.rimbaud-html.partials.site.button-top')
        @endforeach

    @endif
    </section>
@endif


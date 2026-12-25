<section id="quote" class="container mt-4">
    <div class="row">
       <div class="col-lg-8">
           <p class="lead quote mb-1"><strong>{!! $category->getExtraFieldByAlias('quote') !!}</strong></p>
           <p class="small">{!! $category->getExtraFieldByAlias('quote_reference') !!}</p>
       </div>
   </div>
</section>

<section id="influence" class="container mt-4">
    @foreach ($posts as $i => $post)
        <div class="row mb-5">
            @if ($i % 2 !== 0)
                <div class="col-lg-5">
                    @if (isset($post->image))
                        <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                    @endif
                </div>
            @endif

            <div class="col-lg-7">
                <h2 class="">{{ $post->title }}</h2>
                {!! $post->content !!}
            </div>

            @if ($i % 2 === 0)
                <div class="col-lg-5">
                    @if (isset($post->image))
                        <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</section>

@include('themes.rimbaud-html.partials.site.button-top')
</div>


<section id="sites" class="container mt-4">
    @foreach ($posts as $i => $post)
        <div class="row">
            <div class="col-lg-6 section display-6">
                 <h2 class="section-title">{{ $post->title }}</h2>
                 <!--<p class="mt-3">{{ $post->getExtraFieldByAlias('subtitle') }}</p>-->
             </div>
        </div>

        <div class="row mb-5">
            @if ($i % 2 !== 0)
                <div class="col-lg-4 col-xxl-3">
                    @if (isset($post->image))
                        <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                    @endif
                </div>
            @endif

            <div class="col-lg-8 col-xxl-9">
                {!! $post->content !!}
            </div>

            @if ($i % 2 === 0)
                <div class="col-lg-4 col-xxl-3">
                    @if (isset($post->image))
                        <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</section>



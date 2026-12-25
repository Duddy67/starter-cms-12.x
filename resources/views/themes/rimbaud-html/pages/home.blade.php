<section id="quote" class="container mt-4">
    <div class="row">
       <div class="col-lg-6">
           <p class="lead quote mb-1"><strong>{!! $category->getExtraFieldByAlias('quote') !!}</strong></p>
           <p class="small">{!! $category->getExtraFieldByAlias('quote_reference') !!}</p>
       </div>
   </div>
</section>

<section id="headings" class="container mt-4">
    <div class="row">
        <div class="col-lg-6 section-title">
             <h2>{{ $category->getExtraFieldByAlias('section_title') }}</h2>
             <p>{{ $category->getExtraFieldByAlias('section_text') }}</p>
         </div>
   </div>

    <div class="row">
        @foreach ($posts as $post)
            @if ($post->slug == 'a-propos-du-site')
                @continue
            @endif
            <div class="col-lg-4 themes-col">
                <h2 class="text-center">{{ $post->title }}</h2>
                {!! $post->content !!}
                <div class="d-flex aligns-items-center justify-content-center">
                    @if (isset($post->image))
                        <img src="{{ url('/').$post->image->getUrl() }}"  width="240" height="240" class="rounded-circle image-thumbnail" alt="{{ $post->alt_img }}">
                    @endif
                </div>
                <div class="d-flex aligns-items-center justify-content-center">
                    <p class="mt-4"><a class="btn btn-secondary" title="{{ $post->title }}" href="{{ url('/').'/'.$post->slug }}">En savoir plus &raquo;</a></p>
                </div>
            </div><!-- /.col-lg-4 -->
        @endforeach
    </div>
</section>

<div class="container my-5">
    <hr class="hr">
</div>

<section id="about" class="container">
    <div class="row">
        @if ($post = $posts->filterPostsBySlug(['a-propos-du-site'])->first())
            <div class="col-lg-7">
                <h2 class="">{{ $post->title }}</h2>
                {!! $post->content !!}
            </div>
            <div class="col-lg-5">
                @if (isset($post->image))
                    <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                @endif
            </div>
        @endif
    </div>
</section>

@include('themes.rimbaud-html.partials.site.button-top')

@push ('scripts')
    <script type="text/javascript" src="{{ $public }}/js/post/category.js"></script>
@endpush

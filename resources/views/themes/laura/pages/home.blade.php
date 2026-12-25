<section id="overview" class="container mt-4">
    <div class="row">
        <div class="col-lg-6 section display-6">
             <h2 class="section-title">services</h2>
             <p class="mt-3">Duis aute irure dolor in reprehenderit</p>
         </div>
    </div>

       <div class="row">
        @if ($services = $posts->filterPostsByCategories(['overview']))
            @foreach ($services as $service)
                  <div class="col-md-12 col-lg-4">
                    <div class="card p-3">
                    <div class="card-header"><i class="bi bi-{{ $service->getExtraFieldByAlias('icon_name') }} services-icon"></i></div>
                        @if (isset($service->image))
                            <img src="{{ url('/').$service->image->getUrl() }}" width="200px" height="200px" class="card-img-top img-fluid rounded" alt="{{ $service->alt_img }}">
                        @endif
                        <div class="card-body">
                            <h2 class="text-center h4">{{ $service->title }}</h2>
                            {!! $service->excerpt !!}
                            <div class="d-flex aligns-items-center justify-content-center">
                            </div>
                            <div class="d-flex aligns-items-center justify-content-center">
                                <p class="mt-4"><a class="btn btn-secondary" href="{{ url('/').'/'.$service->slug }}">More details &raquo;</a></p>
                            </div>
                        </div>
                    </div>
                </div><!-- /.col-lg-4 -->
            @endforeach
        @endif
    </div>
</section>

<section id="about-me" class="container mt-5">
    <div class="row">
        <div class="col-lg-6 section display-6">
             <h2 class="section-title">about me</h2>
             <p class="mt-3">Duis aute irure dolor in reprehenderit</p>
         </div>
    </div>

    <div class="row">
        @if ($post = $posts->filterPostsBySlug(['about-me'])->first())
            <div class="col-lg-9">
                {!! $post->content !!}
            </div>
            <div class="col-lg-3">
                @if (isset($post->image))
                    <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="">
                @endif
            </div>
        @endif
    </div>
</section>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-6 section display-6">
             <h2 class="section-title">testimonials</h2>
             <p class="mt-3">Duis aute irure dolor in reprehenderit</p>
         </div>
    </div>
</div>

<section id="testimonials" class="testimonials">
  @include('themes.laura.partials.carousel')
</section>


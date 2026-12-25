<section id="services" class="container">
    <div class="row">
        <div class="col-lg-6 section">
             <h2 class="section-title">Services</h2>
         </div>
    </div>

    <div class="row">
        @if ($services = $posts->filterPostsByCategories(['services']))
            @foreach ($services as $service)
                  <div class="col-md-12 col-lg-4">
                    <div class="card p-3">
                    <div class="card-header"><i class="bi bi-{{ $service->getExtraFieldByAlias('icon_name') }} services-icon"></i></div>
                        @if (isset($service->image))
                            <img src="{{ url('/').$service->image->getUrl() }}" width="200px" height="200px" class="card-img-top img-fluid rounded" alt="{{ $service->alt_img }}">
                        @endif
                        <div class="card-body service-card">
                            <h2 class="text-center h4">{{ $service->getExtraFieldByAlias('alt_title') }}</h2>
                            {!! $service->excerpt !!}
                        </div>
                        <div class="d-flex aligns-items-center justify-content-center">
                            @php $catSlug = ($cat = $service->getMainCategory()) ? $cat->slug : ''; @endphp
                            <p class="mt-4">
                              <a class="btn btn-secondary" title="{{ $service->getExtraFieldByAlias('alt_title') }}" href="{{ url('/').'/'.$catSlug }}">En savoir plus &raquo;</a></p>
                        </div>
                    </div>
                </div><!-- /.col-lg-4 -->
            @endforeach
        @endif
    </div>
</section>

<section id="strategy" class="container my-5">
    <div class="row">
        <div class="col-lg-6 section display-6">
             <h2 class="section-title">stratégie</h2>
         </div>
   </div>
    <div class="row">
        @if ($post = $posts->filterPostsBySlug(['ce-qui-vous-rend-unique'])->first())
            <div class="col-lg-7 col-xxl-9">
                {!! $post->content !!}
            </div>
            <div class="col-lg-5 col-xxl-3">
                @if (isset($post->image))
                    <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                @endif
            </div>
        @endif
    </div>
</section>

<section class="container my-5">
     <div class="row">
         <div class="col-lg-6 section display-6">
             <h2 class="section-title">réalisations</h2>
         </div>
    </div>

    <div class="row">
        @if ($realisations = $posts->filterPostsByCategories(['realisations']))
            @foreach ($realisations as $realisation)
                  <div class="col-md-12 col-lg-3">
                    <div class="card p-3">
                    <div class="card-header"><i class="bi bi-{{ $realisation->getExtraFieldByAlias('icon_name') }} services-icon"></i></div>
                        @if (isset($realisation->image))
                            <a href="{{ $realisation->getExtraFieldByAlias('website_url') }}" rel="noopener" target="_blank">
                            <img src="{{ url('/').$realisation->image->getUrl() }}" width="200px" height="200px" class="card-img-top img-fluid rounded" alt="{{ $realisation->alt_img }}"></a>
                        @endif
                        <div class="card-body real-card">
                            <p class="text-center h4 title-color">{{ $realisation->title }}</p>
                            {!! $realisation->content !!}
                        </div>
                    </div>
                </div><!-- /.col-lg-3 -->
            @endforeach
        @endif
    </div>
</section>

@push ('scripts')
    <script type="text/javascript" src="{{ $public }}/codalia/js/menu-opacity.js"></script>
@endpush


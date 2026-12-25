<div class="text-center my-3 hero-btn d-block d-md-none">
    <a href="{{ url('/').'/qui-sommes-nous/4/rejoindre-laventure' }}" class="btn btn-warning btn-sm fw-bold">Nous rejoindre</a>
</div>

<section id="nos-solutions" class="container my-2">
    <div class="row">
        <div class="col section">
             <h2 class="section-title">{{ $category->extra_fields['extra_field_1'] }}<i class="fa-solid fa-puzzle-piece green"></i></h2>
         </div>
    </div>

    <div class="row">
        @if ($solutions = $posts->filterPostsByCategories(['nos-solutions']))
            @foreach ($solutions as $solution)
                  <div class="col-md-12 col-lg-4 d-flex align-items-stretch">
                    <div class="card p-3">
                        <div class="card-body">
                            <h2 class="text-center card-title">{{ $solution->title }}</h2>
                            @if (isset($solution->image))
                                <img src="{{ url('/').$solution->image->getUrl() }}" width="200px" height="200px" class="card-img-top img-fluid rounded mb-3" alt="{{ $solution->alt_img }}">
                            @endif
                            {!! $solution->excerpt !!}
                        </div>
                    <!--<div class="card-header"><i class="bi bi-{{ $solution->getExtraFieldByAlias('icon_name') }} solutions-icon"></i></div>-->
                        <div class="d-flex aligns-items-center justify-content-center">
                            @php $catSlug = ($cat = $solution->getMainCategory()) ? $cat->slug : ''; @endphp
                            <p class="mt-0">
                                <a class="btn btn-secondary" title="{{ $solution->getExtraFieldByAlias('alt_title') }}" href="{{ route('site.show', [$catSlug, $solution->id, $solution->slug]) }}">En savoir plus &raquo;</a></p>
                        </div>
                    </div>
                </div><!-- /.col-lg-4 -->
            @endforeach
        @endif
    </div>
</section>

<section id="association" class="container my-2">
    <div class="row">
        <div class="col section">
             <h2 class="section-title">{{ $category->extra_fields['extra_field_2'] }}<i class="fa-solid fa-puzzle-piece light-orange"></i></h2>
         </div>
   </div>
    <div class="row">
        @if ($post = $posts->filterPostsBySlug(['lassociation'])->first())
            <div class="col-lg-7 col-xxl-5">
                @if (isset($post->image))
                    <img src="{{ url('/').$post->image->getUrl() }}" class="rounded img-fluid" alt="{{ $post->alt_img }}">
                @endif
            </div>
            <div class="col-lg-5 col-xxl-7">
                {!! $post->content !!}
            </div>
        @endif
    </div>
</section>

<section id="news" class="container my-2">
    <div class="row">
        <div class="col section">
             <h2 class="section-title">{{ $category->extra_fields['extra_field_3'] }}<i class="fa-solid fa-puzzle-piece light-green"></i></h2>
         </div>
    </div>

    <div class="row">
        @php $news = $posts->filterPostsByCategory('au-fil-de-la-transition', 'created_at', true); @endphp 
        @if (!$news->isEmpty())
            @foreach ($news as $post)
                <div class="col-md-12 col-lg-4 d-flex align-items-stretch">
                  <div class="card p-3">
                      <div class="card-body">
                          <div class="col-12 mb-2">
                              @date ($post->created_at->tz($page['timezone']), 'd M Y')<i class="fa-solid fa-calendar-days light-green ms-2"></i>
                          </div>
                          @if (isset($post->image))
                              <img src="{{ url('/').$post->image->getUrl() }}" width="200px" height="200px" class="card-img-top img-fluid rounded mb-3" alt="{{ $post->alt_img }}">
                          @endif
                          <h2 class="text-center card-title">{{ $post->title }}</h2>
                          {!! $post->excerpt !!}
                      </div>
                      @if (isset($solution))
                          <div class="d-flex aligns-items-center justify-content-center">
                              @php $catSlug = ($cat = $post->getMainCategory()) ? $cat->slug : ''; @endphp
                              <p class="mt-0">
                                  <a class="btn btn-secondary" title="{{ $post->getExtraFieldByAlias('alt_title') }}" href="{{ route('site.show', [$segments['posts'], $post->id, $post->slug]) }}">En savoir plus &raquo;</a></p>
                          </div>
                      @endif
                  </div>
                </div><!-- /.col-lg-4 -->
            @endforeach
        @endif
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <a class="btn btn-secondary float-end" title="" href="{{ route('posts.categories', [5, 'au-fil-de-la-transition']) }}">Voir toutes les news</a>
        </div>
    </div>
</section>

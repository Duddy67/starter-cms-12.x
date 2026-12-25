<div class="d-flex align-items-center justify-content-center h-100" style="background-color: rgba(0, 0, 0, 0.6);">
    <div class="col-lg-8 mx-4 mx-lg-0 text-light animate__animated animate__backInLeft animate__slower">
    <!--<div class="col-lg-8 mx-4 mx-lg-0 text-light">-->
       @if (isset($post))
           <h1 class="hero-title mt-5 mb-sm-0 mb-md-4">{{ $post->title }}</h1>
           <div class="mb-sm-0 mb-4 hero-lead mt-sm-5 mt-md-5">
            {!! $post->excerpt !!}
           </div>
       @elseif (isset($category))
           <h1 class="hero-title">{{ $category->getExtraFieldByAlias('extra_title') }}</h1>
           <div class="mb-sm-0 mb-4 hero-lead mt-sm-5 mt-md-5">
               {!! $category->description !!}
           </div>
       @endif
    </div>
</div>

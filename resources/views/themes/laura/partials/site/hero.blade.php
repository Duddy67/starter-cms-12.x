<div class="d-flex justify-content-end">
    <!--<div class="col-lg-8 mx-4 mx-lg-0 text-light animate__animated animate__backInLeft animate__slower">-->
    @if (isset($category))
        <div class="spot-light text-center text-light mb-sm-0 mt-sm-2 mt-md-3">
            <h1 class="hero-title">{{ $category->getExtraFieldByAlias('extra_title') }}</h1>
            {!! $category->description !!} 
        </div>
    @endif
</div>


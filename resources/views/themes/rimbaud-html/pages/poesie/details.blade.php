<section class="container mt-5">
    <div class="row">
        <div class="col-lg-10">
            <p class="float-end mt-0 mb-2 me-3"><a class="btn btn-secondary px-5" href="{{ route('site.index', ['pages' => $page['name']]) }}#poemes">Retour</a></p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-sm-12 col-lg-6">
            <h3 class="mb-4">{{ $post->title }}</h3>
            {!! $post->content !!}
        </div>
    </div>

@include('themes.rimbaud-html.partials.site.button-top')
</section>


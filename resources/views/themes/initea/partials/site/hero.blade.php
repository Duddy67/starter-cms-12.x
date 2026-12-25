<div class="hero-content">
    @if (isset($category))
        <div class="text-center text-light hero-title">
            {!! $category->description !!} 
        </div>
    @endif

    <div class="text-center hero-btn d-none d-md-block hero-button">
        <a href="{{ url('/').'/qui-sommes-nous/4/rejoindre-laventure' }}" class="btn btn-warning btn-lg me-4 fw-bold">Rejoindre l'aventure</a>
    </div>
</div>

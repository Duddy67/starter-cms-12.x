<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">Rimbaud<span class="html">.html</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            @if ($page['menu'] = $page['menu']::getMenu('main-menu'))
                <ul id="navbar-top" class="navbar-nav mx-auto mb-2 mb-md-0">
                    @foreach ($page['menu']->getMenuItems() as $item)
                        @php $slug = (isset($category)) ? $category->slug : $page['name']; 
                             $active = (substr($item->url, 1) == $slug || ($item->url == '/' && $slug == 'home')) ? 'active' : ''; @endphp
                        @include ('themes.rimbaud-html.partials.menu.items', ['active' => $active])
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('search') }}" class="d-flex">
                <input class="form-control me-2" name="keyword" type="search" placeholder="Recherche" aria-label="Recherche">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>


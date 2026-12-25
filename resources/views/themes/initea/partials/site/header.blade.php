<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container-fluid">
        <div class="brand-container">
            <a href="{{ url('/') }}">
            <img class="logo" src="{{ asset('/initea/images/logo-200-200.png') }}" alt="logo de l'association INITEA" width="60" height="60" />
            <span class="brand brand-color d-block">INITEA</span>
            <span class="slogan">Initiatives de Transition en Action</span></a>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            @if ($page['menu'] = $page['menu']::getMenu('main-menu'))
                <ul id="navbar-top" class="navbar-nav ms-auto mb-2 mb-md-0">
                    @foreach ($page['menu']->getMenuItems() as $item)
                        @php $slug = (isset($category)) ? $category->slug : $page['name']; 
                             $active = (substr($item->url, 1) == $slug || ($item->url == '/' && $slug == 'home')) ? 'active' : ''; @endphp
                        @include ('themes.initea.partials.menu.items', ['active' => $active])
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</nav>

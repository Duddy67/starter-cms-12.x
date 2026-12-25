<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">Laura Halick</a><span class="navbar-subtitle"><h2>singing teacher</h2></span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            @if ($page['menu'] = $page['menu']::getMenu('main-menu'))
                <ul id="navbar-top" class="navbar-nav mb-2 mb-md-0">
                    @foreach ($page['menu']->getMenuItems() as $item)
                        @php $slug = (isset($category)) ? $category->slug : $page['name']; 
                             $active = (substr($item->url, 1) == $slug || ($item->url == '/' && $slug == 'home')) ? 'active' : ''; @endphp
                        @include ('themes.laura.partials.menu.items', ['active' => $active])
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</nav>

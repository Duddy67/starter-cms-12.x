@php $bgBlack = ($page['name'] == 'home') ? '' : 'bg-dark'; @endphp

<nav class="navbar navbar-expand-lg {{ $bgBlack }} fixed-top" id="navbar">
    <div class="justify-content-start navbar-brand">
        <a href="{{ url('/') }}">&lt;/ <span class="brand-color">codalia</span> &gt;</a>
        @if ($page['name'] != 'home' && $page['name'] != 'blog-details')
            <span class="navbar-subtitle"><h1>Création de site internet</h1></span>
        @endif
    </div>

    <button class="navbar-toggler" id="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    @if ($page['menu'])
        <div class="collapse navbar-collapse justify-content-end me-2" id="navbarCollapse">
            <ul class="navbar-nav navbar-top mb-2">
                @foreach ($page['menu']->getMenuItems() as $item)
                    @php $slug = (isset($category)) ? $category->slug : $page['name']; 
                         $active = (substr($item->url, 1) == $slug || ($item->url == '/' && $slug == 'home')) ? 'active' : ''; @endphp
                    @include ('themes.codalia.partials.menu.items', ['active' => $active])
                @endforeach
            </ul>
        </div>
    @endif
</nav>


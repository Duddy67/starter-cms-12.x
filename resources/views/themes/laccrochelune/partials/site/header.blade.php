@php $bgBlack = ($page['name'] == 'home') ? '' : 'background-black'; @endphp

<nav class="navbar navbar-expand-lg navbar-light fixed-top {{ $bgBlack }}" id="laccrochelune-navbar">
    <div class="justify-content-start navbar-logo">
        <a class="" id="navbar-brand" href="{{ url('/') }}"><div class="logo-title">L'accroche<br /><i class="icon-hanging-moon-2"></i><span class="blue-moon">Lune</span></div></a>
    </div>
<span id="navbar-subtitle" class="navbar-subtitle">electro song à texte</span>
    <button class="navbar-toggler me-2" id="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>

        @if ($page['menu'])
            <div class="collapse navbar-collapse justify-content-end me-2 mt-2" id="navbarCollapse">
                <ul class="navbar-nav mr-auto">
                    @foreach ($page['menu']->getMenuItems() as $item)
                        @include ('themes.laccrochelune.partials.menu.items')
                    @endforeach
                </ul>
            </div>
        @endif
</nav>

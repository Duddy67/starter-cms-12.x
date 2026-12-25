<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @inject ('setting', 'App\Models\Cms\Setting')
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ (isset($metaData) && !empty($metaData['meta_page_title'])) ? $metaData['meta_page_title'] : $setting::getValue('app', 'name') }}</title>
        @if (isset($metaData))
            @include('themes.codalia.partials.site.metadata')
        @endif

        @php $public = url('/'); @endphp
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <!-- Bootstrap Font Icon CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
        <!-- Custom CSS -->
        <link rel="stylesheet" href="{{ asset('/codalia/css/style.css') }}">
        <!-- Animate library -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
        <!-- Google fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Work Sans:100,200,300,400,500|Whisper|Alex Brush">

        <!-- Favicon -->
        <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}"/>
    </head>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-02N5V3Q372"></script>
    <script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());

	gtag('config', 'G-02N5V3Q372');
    </script>

    <body>
        <!-- Header -->
        <header>
            @include('themes.codalia.partials.site.header')
        </header>

        @if ($page['name'] == 'home')
        <section id="hero" class="hero-banner">
            @include('themes.codalia.partials.site.hero')
        </section>
        @endif

        @php $margin = ($page['name'] == 'home') ? '' : 'top-content-margin'; @endphp
        <!-- Content -->
        <section id="layout-content" class="{{ $margin }}">
	    @if (view()->exists('themes.codalia.pages.'.$page['name']))
		@include('themes.codalia.pages.'.$page['name'])
	    @else
		@include('themes.codalia.pages.404')
	    @endif
        </section>

        <!-- Footer -->
        <footer id="footer" class="pt-4">
            @include('themes.codalia.partials.site.footer')
        </footer>

        <!-- Bootstrap JS Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script type="text/javascript" src="{{ asset('/js/parent.menu.links.clickable.js') }}"></script>
        <!-- Adds possible extra js scripts pushed by pages and partials. -->
        @stack ('scripts')

	@include('themes.codalia.partials.cookie-info.index')
    </body>
</html>

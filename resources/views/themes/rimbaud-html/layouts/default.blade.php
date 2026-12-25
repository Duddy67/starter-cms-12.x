<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @inject ('setting', 'App\Models\Cms\Setting')
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ (isset($metaData) && !empty($metaData['meta_page_title'])) ? $metaData['meta_page_title'] : $setting::getValue('app', 'name') }}</title>
        @if (isset($metaData))
            @include('themes.rimbaud-html.partials.site.metadata')
        @endif

        @php $public = url('/'); @endphp
            <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <!-- Bootstrap Font Icon CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
        <!-- Custom CSS -->
	<link rel="stylesheet" href="{{ asset('/rimbaud-html/css/style.css') }}">
        <!-- Animate library -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
        <!-- Google fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Tangerine|The Nautigal|Albert Sans|Whisper|Alex Brush|Work Sans:100,200,300,400,500">
	<!-- Favicon -->
        <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}"/>
    </head>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-F3S6J301LD"></script>
    <script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'G-F3S6J301LD');
    </script>

    <body>
        <!-- Header -->
        <header>
            @include('themes.rimbaud-html.partials.site.header')
        </header>

        @php $height = (isset($posts) && $page['name'] != 'search') ? 'hero-full' : 'hero-half'; @endphp
        <section id="hero" class="{{ $height }}">
            @include('themes.rimbaud-html.partials.site.hero')
        </section>

        <!-- Content -->
        <main>
            @include('themes.rimbaud-html.pages.'.$page['name'])
        </main>

        <!-- Footer -->
        <footer class="footer text-center text-lg-start text-muted">
            @include('themes.rimbaud-html.partials.site.footer')
        </footer>

        <!-- Bootstrap JS Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script type="text/javascript" src="{{ asset('/js/parent.menu.links.clickable.js') }}"></script>
        <!-- Adds possible extra js scripts pushed by pages and partials. -->
        @stack ('scripts')

	@include('themes.rimbaud-html.partials.cookie-info.index')
    </body>
</html>

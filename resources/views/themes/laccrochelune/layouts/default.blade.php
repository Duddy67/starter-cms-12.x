<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" translate="no">
    @inject ('setting', 'App\Models\Cms\Setting')
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="google" content="notranslate">
        <title>{{ (isset($metaData) && !empty($metaData['meta_page_title'])) ? $metaData['meta_page_title'] : $setting::getValue('app', 'name') }}</title>
        @if (isset($metaData))
            @include('themes.laccrochelune.partials.site.metadata')
        @endif

        @php $public = url('/'); @endphp
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <!-- Bootstrap Font Icon CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">
        <!-- Font Awesome Icon CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
	<!-- Custom CSS file -->
	<link rel="stylesheet" href="{{ asset('/laccrochelune/css/style.css') }}">
        <!-- Google fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Work Sans:100,200,300,400,500|Darker Grotesque|Reddit Sans Condensed">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}"/>
    </head>
    <body>

    <!-- Header -->
    <header id="layout-header">
        @include('themes.laccrochelune.partials.site.header')
    </header>

    @if ($page['name'] == 'home')
        <section id="hero" class="hero-banner">
            @include('themes.laccrochelune.partials.site.hero')
        </section>
    @endif

    @php $margin = ($page['name'] == 'home') ? '' : 'top-content-margin'; @endphp

    <!-- Content -->
    <section id="layout-content" class="{{ $margin }}">
        @include('themes.laccrochelune.pages.'.$page['name'])
    </section>

    <!-- Footer -->
    <footer id="layout-footer" class="page-footer pt-4">
        @include('themes.laccrochelune.partials.site.footer')
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/javascript" src="{{ asset('/js/parent.menu.links.clickable.js') }}"></script>
    <!-- Adds possible extra js scripts pushed by pages and partials. -->
    @stack ('scripts')

    @include('themes.laccrochelune.partials.cookie-info.index')
    </body>
</html>

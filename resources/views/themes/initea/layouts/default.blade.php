<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @inject ('setting', 'App\Models\Cms\Setting')
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ (isset($metaData) && !empty($metaData['meta_page_title'])) ? $metaData['meta_page_title'] : $setting::getValue('app', 'name') }}</title>
        @if (isset($metaData))
            @include('themes.initea.partials.site.metadata')
        @endif

        @php $public = url('/'); @endphp
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <!-- Bootstrap Font Icon CSS -->
        <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">-->
        <!-- Font Awesome Icon CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
	<!-- Custom CSS file -->
	<link rel="stylesheet" href="{{ asset('/initea/css/style.css') }}">
        <!-- Google fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Work Sans:100,200,300,400,500|Anton|Dosis">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Bootstrap Font Icon CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"/>
    </head>
    <body>

        <!-- Header -->
        <header id="layout-header">
            @include('themes.initea.partials.site.header')
        </header>

        @if ($page['name'] == 'home')
            <section id="hero" class="hero-banner">
                @include('themes.initea.partials.site.hero')
            </section>
        @else
            @if (isset($post) && $post->getMainCategory() !== null && $post->getMainCategory()->slug == 'au-fil-de-la-transition')
                @php $banner = $post->getMainCategory()->slug;
                     $title = $post->getMainCategory()->name; @endphp
            @elseif (isset($post))
                @php $banner = $post->slug;
                     $title = $post->title; @endphp
            @elseif (isset($category))
                @php $banner = $category->slug; 
                     $title = $category->name; @endphp
            @elseif ($page['name'] == 'contact')
                @php $banner = 'contact'; 
                     $title = $category->name; @endphp
            @else
                @php $banner = 'unknown'; 
                     $title = 'unknown'; @endphp
            @endif

            <div class="page-banner banner-{{ $banner }}">
                <div class="text-light">
                    <h1 class="banner-title">{{ $title }}</h1>
                </div>
            </div>
        @endif

        @php $margin = ($page['name'] == 'home') ? 'home-top-content-margin' : 'top-content-margin'; @endphp
        <!-- Content -->
        <section id="layout-content" class="pt-lg-4 {{ $margin }}">
            @if (view()->exists('themes.initea.pages.'.$page['name']))
                @include('themes.initea.pages.'.$page['name'])
            @else
                @include('themes.initea.pages.404')
            @endif
        </section>


        <!-- Footer -->
        <footer id="layout-footer" class="page-footer pt-4">
            @include('themes.initea.partials.site.footer')
        </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/javascript" src="{{ asset('/js/parent.menu.links.clickable.js') }}"></script>
    <!-- Adds possible extra js scripts pushed by pages and partials. -->
    @stack ('scripts')

    @include('themes.initea.partials.cookie-info.index')
    </body>
</html>

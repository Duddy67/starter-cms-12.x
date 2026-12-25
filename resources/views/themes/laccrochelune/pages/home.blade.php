
@if (isset($category) && $category)
    @if (count($posts))
        @foreach ($posts as $key => $post)
            <section id="{{ $post->slug }}" class="container mt-4">
                @if ($post->slug == 'la-chanson-du-mois')
                    <div class="row">
                        <div class="col-lg-8">
                            <h2 class="section-title">{{ $post->title }}</h2>

                            {!! $post->content !!}

                            @php $audioFile = ($post->getExtraFieldByAlias('audio_file')) ? $post->getExtraFieldByAlias('audio_file') : ''; @endphp
                            <div class="player">
                                <audio controls controlsList="nodownload" src="{{ asset('storage/audio/'.$audioFile) }}"></audio>
                            </div>

                            @php $intro = ($post->getExtraFieldByAlias('category_intro')) ? $post->getExtraFieldByAlias('category_intro') : ''; @endphp
                            <div class="blockquote">
                                <p class="quoting-homepage">{!! $intro !!}</p>
                            </div>

                            @php $songUrl = ($post->getExtraFieldByAlias('song_url')) ? $post->getExtraFieldByAlias('song_url') : ''; @endphp
                            <p class="mt-4">
                                <a class="btn btn-secondary" title="{{ $post->title }}" href="{{ url('/').$songUrl }}">En savoir plus &raquo;</a>
                            </p>
                        </div>

                        <div class="col-4 d-none d-lg-block">
                            <img class="post-image img-fluid rounded img-thumbnail" src="{{ url('/').$post->image->getUrl() }}" alt="{{ $post->alt_img }}">
                        </div>
                    </div>
                @elseif ($key % 2)
                    <div class="row">
                        <div class="col-lg-8 order-lg-2">
                            <h2 class="section-title">{{ $post->title }}</h2>
                            {!! $post->content !!}
                        </div>

                        <div class="col-lg-4 order-lg-1">
                        @if ($category->settings['show_post_image'] && $post->image)
                            <img class="post-image img-fluid rounded" src="{{ url('/').$post->image->getUrl() }}" alt="{{ $post->alt_img }}">
                        @endif
                        </div>
                    </div>
                @else
                    <div class="row">
                        <div class="col-lg-8">
                            <h2 class="section-title">{{ $post->title }}</h2>
                            {!! $post->content !!}
                        </div>

                        <div class="col-lg-4">
                        @if ($category->settings['show_post_image'] && $post->image)
                            <img class="post-image img-fluid rounded" src="{{ url('/').$post->image->getUrl() }}" alt="{{ $post->alt_img }}">
                        @endif
                        </div>
                    </div>
                @endif
            </section>
        @endforeach
    @else
        <div>No post</div>
    @endif
@endif

@push ('scripts')
    <script type="text/javascript" src="{{ $public }}/js/post/category.js"></script>
    <script type="text/javascript" src="{{ $public }}/laccrochelune/js/menu-opacity.js"></script>
@endpush

<div class="container puzzle-background">
    @php $count = $limit = $color = 0; @endphp
    @php $accordion = false; @endphp
    @php $colors = ['green', 'light-orange', 'light-green', 'yellow']; @endphp

    @foreach ($post->layoutItems as $key => $item)
        @if ($count == 0)
            <div class="row">
        @endif

        @if (isset($item->data['class']) && strpos($item->data['class'], 'accordion-start'))
            <div class="accordion" id="initea-accordion">
            @php $accordion = true; @endphp
        @endif

        @if ($item->type == 'group_start' && !$accordion)
            @php $groupStart = $item; // Store the current group_start item. @endphp
            @if (!empty($item->data['groups_in_row']))
               @php $limit = $item->data['groups_in_row']; @endphp
            @endif
            <div class="{{ $item->data['class'] }}">
        @endif

        @if ($item->type == 'group_end' && !$accordion)
            </div>

            @if (isset($groupStart->data['class']) && strpos($groupStart->data['class'], 'accordion-end'))
                </div>
                @php $accordion = false; @endphp
            @endif

            @if ($count == $limit)
                </div>
                @php $count = $limit = 0; @endphp
            @endif

            @continue
        @endif

        @if ($accordion)
            @if ($item->type == 'title')
                @php $accordionItemId = $key; @endphp
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $accordionItemId }}" aria-expanded="false" aria-controls="collapse{{ $accordionItemId }}">
                          {{ $item->text }}
                        </button>
                    </h2>
            @endif

            @if ($item->type == 'text_block')
                    <div id="collapse{{ $accordionItemId }}" class="accordion-collapse collapse" data-bs-parent="#initea-accordion">
                        <div class="accordion-body">
                            {!! $item->text !!}
                        </div>
                    </div>
                </div>
            @endif

            @continue
        @endif

        @if ($item->type == 'title')
            @php $color = ($color < count($colors)) ? $color : 0; @endphp
            <h2 class="h3">{{ $item->text }}<i class="fa-solid fa-puzzle-piece {{ $colors[$color] }}"></i></h2>
            @php $color++; @endphp
            @continue
        @endif

        @if ($item->type == 'text_block')
            {!! $item->text !!}
            @continue
        @endif

        @if ($item->type== 'image')
            <img class="rounded img-fluid" src="{{ url('/').$item->data['url'] }}" alt="{{ $item->text }}">
            @continue
        @endif

        @php $count++; @endphp
    @endforeach

    @if ($post->slug == 'rejoindre-laventure')
        @include('themes.initea.partials.join-us')
    @endif

    @if ($post->getExtraFieldByAlias('translations'))
        <span>Translations: </span>{{ $post->getExtraFieldByAlias('translations') }}
    @endif

    @if ($post->settings['show_categories'] && count($post->categories))
        <p class="categories">
            <h6>Categories</h6>
            @foreach ($post->categories as $category)
                <a href="{{ url('/'.$segments['posts'].$category->getUrl()) }}" class="btn btn-primary btn-sm active" role="button" aria-pressed="true">{{ $category->name }}</a>
            @endforeach
        </p>
    @endif

    @if ($post->settings['allow_comments'])
        @include('themes.initea.partials.post.comments')
    @endif
</div>

@push ('scripts')
    <script type="text/javascript" src="{{ $public }}/initea/js/image.zoom.in.js"></script>
@endpush

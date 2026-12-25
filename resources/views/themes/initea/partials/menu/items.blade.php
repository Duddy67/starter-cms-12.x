@php 
    $dropdown = (count($item->children) > 0) ? 'dropdown' : ''; 
    $dropdownLink = (count($item->children) > 0) ? 'dropdown-toggle' : ''; 
    // Check for no opening menu links.
    $url = ($item->anchor == '#') ? 'javascript: void(0)' : url($item->url).$item->anchor;
@endphp

<li class="nav-item {{ $item->class }} {{ $dropdown }}">
    <a class="nav-link {{ $dropdownLink }} {{ $item->class }} menu-item" href="{{ $url }}"
    @if ($dropdown)
        id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
    @endif
    >{{ $item->title }}</a>

    @if (count($item->children) > 0)
        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
	    @foreach ($item->children as $item)
	        <a class="dropdown-item" href="{{ url($item->url) }}">{{ $item->title }}</a>
	    @endforeach
	</div>
    @endif
</li>

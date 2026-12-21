@if ($paginator->hasPages())
<ul>
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
        <li><button class="prev-page" disabled><i class="far fa-chevron-left"></i></button></li>
    @else
        <li><a href="{{ $paginator->previousPageUrl() }}" class="prev-page"><i class="far fa-chevron-left"></i></a></li>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
        {{-- "Three Dots" Separator --}}
        @if (is_string($element))
            <li><span>{{ $element }}</span></li>
        @endif

        {{-- Array Of Links --}}
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <li><button class="active">{{ $page }}</button></li>
                @else
                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" class="next-page"><i class="far fa-chevron-right"></i></a></li>
    @else
        <li><button class="next-page" disabled><i class="far fa-chevron-right"></i></button></li>
    @endif
</ul>
@endif
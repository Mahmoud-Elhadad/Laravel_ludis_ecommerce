@if ($paginator->hasPages())
<ul class="shop-p__pagination">

    {{-- زرار Previous --}}
    @if ($paginator->onFirstPage())
        <li class="disabled">
            <span class="fas fa-angle-left"></span>
        </li>
    @else
        <li>
            <a class="fas fa-angle-left" href="{{ $paginator->previousPageUrl() }}"></a>
        </li>
    @endif

    {{-- الأرقام --}}
    @foreach ($elements as $element)
        @if (is_array($element))
            @foreach ($element as $page => $url)
                <li class="{{ $page == $paginator->currentPage() ? 'is-active' : '' }}">
                    <a href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
        @endif
    @endforeach

    {{-- زرار Next --}}
    @if ($paginator->hasMorePages())
        <li>
            <a class="fas fa-angle-right" href="{{ $paginator->nextPageUrl() }}"></a>
        </li>
    @else
        <li class="disabled">
            <span class="fas fa-angle-right"></span>
        </li>
    @endif

</ul>
@endif

@props(['items' => []])

<nav aria-label="Breadcrumb" class="mb-5">
    <ol class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-[#5A6860]">
        @foreach ($items as $idx => $item)
            @if ($idx > 0)
                <li aria-hidden="true" class="text-[#8FAE91]">/</li>
            @endif
            <li>
                @if (!empty($item['url']) && $idx < count($items) - 1)
                    <a href="{{ $item['url'] }}" class="hover:text-[#244B3A] hover:underline">{{ $item['label'] }}</a>
                @else
                    <span class="font-semibold text-[#26332C]" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

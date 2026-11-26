<nav aria-label="Navigasi informasi kebencanaan">
    <div class="inf-side__group">
        <p class="inf-side__label">Informasi</p>
        <ul><li><a href="{{ route('public.informasi') }}" class="inf-side__link" @if(!$slug) aria-current="page" @endif><i>01</i>Ringkasan</a></li></ul>
    </div>
    <div class="inf-side__group">
        <p class="inf-side__label">Panduan Bencana</p>
        <ul>
            @foreach ($list as $i => $x)
                <li><a href="{{ route('public.informasi', ['slug' => $x['slug']]) }}" class="inf-side__link {{ empty($x['stages']) && empty($x['tips']) ? 'is-soon' : '' }}" @if($slug === $x['slug']) aria-current="page" @endif><i>{{ str_pad($i + 2, 2, '0', STR_PAD_LEFT) }}</i>{{ $x['name'] }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>

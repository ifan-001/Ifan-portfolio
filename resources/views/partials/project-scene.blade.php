{{-- Small working diagram of what a project does. Expects $scene (project slug). Motion lives in css/projects.css and only runs while on screen. --}}
<svg class="pj-scene sc-{{ $scene }}" viewBox="0 0 320 200" fill="none" aria-hidden="true" focusable="false">
@switch($scene)
    @case('adshield')
        {{-- DNS requests reach the filter: ad and tracker lookups stop, the normal one goes through --}}
        <g class="sc-line"><path d="M20 50H300M20 100H300M20 150H300" stroke-dasharray="2 6"/></g>
        <g class="sc-pass"><rect class="sc-chip" x="14" y="86" width="92" height="28" rx="6"/><text x="60" y="104" text-anchor="middle">news.example</text></g>
        <g class="sc-stop"><rect class="sc-chip" x="14" y="36" width="92" height="28" rx="6"/><text x="60" y="54" text-anchor="middle">ads.example</text></g>
        <g class="sc-stop sc-stop-b"><rect class="sc-chip" x="14" y="136" width="92" height="28" rx="6"/><text x="60" y="154" text-anchor="middle">track.example</text></g>
        <path class="sc-solid" d="M206 24l34 12v54c0 40-16 66-34 82-18-16-34-42-34-82V36z"/>
        <path class="sc-mark" d="M192 98l10 11 19-23"/>
        @break

    @case('nuclei-segmentation')
        {{-- A scan line passes over stained cells and outlines each nucleus it finds --}}
        @php $cells = [[38,52,17,13,20],[84,120,15,19,-15],[70,30,12,10,0],[128,70,20,15,35],[150,148,16,13,-30],[186,38,14,18,12],[208,104,21,16,-20],[248,156,15,12,10],[262,62,17,14,40],[34,158,14,12,0],[296,116,12,16,0]]; @endphp
        @foreach($cells as [$x, $y, $rx, $ry, $r])
            <ellipse class="sc-cell" cx="{{ $x }}" cy="{{ $y }}" rx="{{ $rx }}" ry="{{ $ry }}" transform="rotate({{ $r }} {{ $x }} {{ $y }})"/>
        @endforeach
        @foreach($cells as [$x, $y, $rx, $ry, $r])
            <ellipse class="sc-found" style="animation-delay: {{ round($x / 320 * 3, 2) }}s" cx="{{ $x }}" cy="{{ $y }}" rx="{{ $rx + 4 }}" ry="{{ $ry + 4 }}" transform="rotate({{ $r }} {{ $x }} {{ $y }})"/>
        @endforeach
        <path class="sc-scan" d="M0 8V192"/>
        @break

    @case('portfolio-platform')
        {{-- Requests answered one after another --}}
        <rect class="sc-panel" x="24" y="22" width="272" height="156" rx="8"/>
        @foreach([['GET', '/', '200'], ['GET', '/feed', '200'], ['POST', '/chat', '201'], ['GET', '/resume', '200']] as $n => [$verb, $path, $code])
            <g class="sc-req" style="animation-delay: {{ $n * .9 }}s">
                <text class="sc-dim" x="44" y="{{ 56 + $n * 30 }}">{{ $verb }}</text>
                <text x="88" y="{{ 56 + $n * 30 }}">{{ $path }}</text>
                <text class="sc-ok" x="276" y="{{ 56 + $n * 30 }}" text-anchor="end">{{ $code }}</text>
            </g>
        @endforeach
        <rect class="sc-caret" x="44" y="160" width="7" height="12"/>
        @break

    @case('c2c-web-system')
        {{-- An item goes one way, the payment comes back --}}
        <path class="sc-line" d="M84 78H236M84 126H236" stroke-dasharray="2 6"/>
        <circle class="sc-panel" cx="52" cy="102" r="32"/><circle class="sc-panel" cx="268" cy="102" r="32"/>
        <text x="52" y="106" text-anchor="middle">seller</text><text x="268" y="106" text-anchor="middle">buyer</text>
        <g class="sc-item"><rect class="sc-chip" x="86" y="60" width="34" height="34" rx="5"/><path class="sc-mark" d="M94 84l7-9 5 6 3-4 5 7"/></g>
        <g class="sc-coin"><circle class="sc-solid" cx="218" cy="126" r="13"/><text x="218" y="130" text-anchor="middle">৳</text></g>
        @break

    @case('c2c-android-app')
        {{-- Browsing listings on the phone --}}
        <defs><clipPath id="sc-phone-clip"><rect x="112" y="20" width="96" height="180"/></clipPath></defs>
        <g clip-path="url(#sc-phone-clip)"><g class="sc-feed">
            @for($n = 0; $n < 6; $n++)
                <rect class="{{ $n % 3 === 1 ? 'sc-solid' : 'sc-chip' }}" x="120" y="{{ 34 + $n * 56 }}" width="80" height="34" rx="5"/>
                <path class="sc-line" d="M120 {{ 77 + $n * 56 }}h52"/>
            @endfor
        </g></g>
        <path class="sc-frame" d="M106 204V26a14 14 0 0 1 14-14h80a14 14 0 0 1 14 14v178"/>
        <circle class="sc-tap" cx="160" cy="118" r="12"/>
        @break

    @case('rental-solution')
        {{-- Flats light up as tenants are recorded --}}
        <rect class="sc-panel" x="34" y="20" width="112" height="170" rx="4"/>
        @for($r = 0; $r < 4; $r++)@for($c = 0; $c < 3; $c++)
            <rect class="sc-win" style="animation-delay: {{ (($r * 5 + $c * 7) % 12) * .4 }}s" x="{{ 48 + $c * 31 }}" y="{{ 36 + $r * 37 }}" width="22" height="24" rx="2"/>
        @endfor @endfor
        @foreach(['flat 1A', 'flat 2C', 'flat 3B', 'flat 4A'] as $n => $flat)
            <g class="sc-req" style="animation-delay: {{ $n * .9 }}s"><text x="176" y="{{ 52 + $n * 37 }}">{{ $flat }}</text><text class="sc-ok" x="290" y="{{ 52 + $n * 37 }}" text-anchor="end">let</text></g>
            <path class="sc-line" d="M176 {{ 64 + $n * 37 }}H290"/>
        @endforeach
        @break

    @case('quizifly')
        {{-- A live battle: the clock runs, both players answer, scores move --}}
        <rect class="sc-track" x="20" y="18" width="280" height="4" rx="2"/><rect class="sc-clock" x="20" y="18" width="280" height="4" rx="2"/>
        @foreach([['A', 20, 44], ['B', 166, 44], ['C', 20, 82], ['D', 166, 82]] as [$l, $x, $y])
            <rect class="sc-chip {{ $l === 'C' ? 'sc-answer' : '' }}" x="{{ $x }}" y="{{ $y }}" width="134" height="28" rx="6"/>
            <text x="{{ $x + 14 }}" y="{{ $y + 18 }}">{{ $l }}</text><path class="sc-line" d="M{{ $x + 34 }} {{ $y + 14 }}h{{ $l === 'B' || $l === 'C' ? 70 : 52 }}"/>
        @endforeach
        <text x="20" y="143">player 1</text><rect class="sc-track" x="84" y="134" width="216" height="10" rx="2"/><rect class="sc-score" x="84" y="134" width="216" height="10" rx="2"/>
        <text x="20" y="173">player 2</text><rect class="sc-track" x="84" y="164" width="216" height="10" rx="2"/><rect class="sc-score sc-score-b" x="84" y="164" width="216" height="10" rx="2"/>
        @break

    @default
        {{-- Browser, application, database --}}
        <path class="sc-line" d="M92 100h36M192 100h36" stroke-dasharray="2 6"/>
        <rect class="sc-panel" x="20" y="74" width="72" height="52" rx="6"/><rect class="sc-panel" x="128" y="74" width="64" height="52" rx="6"/><rect class="sc-panel" x="228" y="74" width="72" height="52" rx="6"/>
        <text x="56" y="104" text-anchor="middle">client</text><text x="160" y="104" text-anchor="middle">app</text><text x="264" y="104" text-anchor="middle">data</text>
        <circle class="sc-solid sc-hop" cx="92" cy="100" r="5"/>
@endswitch
</svg>

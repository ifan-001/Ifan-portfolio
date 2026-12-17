{{-- Bullet list. Text written as "Short label: detail" shows the label as a bold lead-in. --}}
<ul class="sx-points">
    @foreach($points as $point)
        @php
            [$lead, $detail] = is_array($point)
                ? [$point['title'] ?? '', $point['description'] ?? '']
                : (preg_match('/^([^:.(]{2,40}):\s+(.+)$/su', $point, $m) ? [$m[1], $m[2]] : ['', $point]);
        @endphp
        <li>@if($lead !== '')<strong>{{ $lead }}</strong>@endif<span>{{ $detail }}</span></li>
    @endforeach
</ul>

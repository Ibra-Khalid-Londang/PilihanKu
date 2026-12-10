@php
    $step = max(1, (int) ceil($days->max('clicks') / 3));
    $max = $step * 3;
    $points = $days->values()->map(fn ($day, $i) => [26 + $i * 96, 110 - 98 * $day['clicks'] / $max]);
    $line = 'M '.implode(' ', $points->first());
    foreach ($points->slice(1) as $i => [$x,$y]) {
        [$previousX,$previousY] = $points[$i-1];
        $mid = ($x + $previousX) / 2;
        $line .= " C $mid $previousY, $mid $y, $x $y";
    }
@endphp
<div class="chart"><svg viewBox="0 0 622 133" preserveAspectRatio="none" role="img" aria-label="Klik harian. {{ $days->map(fn($d) => $d['label'].' '.$d['clicks'].' klik')->join(', ') }}">
<defs><linearGradient id="area-color" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8ef3ce" stop-opacity=".32"/><stop offset="1" stop-color="#8ef3ce" stop-opacity=".015"/></linearGradient></defs>
@foreach(range(0,3) as $tick)
<line x1="26" x2="602" y1="{{ 110 - $tick*98/3 }}" y2="{{ 110 - $tick*98/3 }}" stroke="#47716f" stroke-dasharray="3 5"/>
<text x="0" y="{{ 114 - $tick*98/3 }}" fill="#bdd4d1" font-size="10">{{ $tick*$step }}</text>
@endforeach
<path d="{{ $line }} L 602 110 L 26 110 Z" fill="url(#area-color)"/>
<path d="{{ $line }}" fill="none" stroke="#8ef3ce" stroke-width="3" vector-effect="non-scaling-stroke"/>
@foreach($points as $i=>[$x,$y])<circle cx="{{ $x }}" cy="{{ $y }}" r="3.4" fill="#a8f9d9"><title>{{ $days[$i]['label'] }} · {{ $days[$i]['clicks'] }} klik</title></circle>@endforeach
</svg><div class="chart-dates">@foreach($days as $day)<span>{{ $day['label'] }}</span>@endforeach</div></div>

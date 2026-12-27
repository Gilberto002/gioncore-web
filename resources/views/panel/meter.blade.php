<div class="meter">
<div class="row"><b>{{ number_format($plan['used'] / $plan['total'] * 100,2) }}% ocupado</b><small>{{ $plan['free'] }} GB libres</small></div>
<progress value="{{ $plan['used'] }}" max="{{ $plan['total'] }}" aria-label="Disco de {{ $plan['name'] }}"></progress>
<small>{{ $plan['used'] }} GB de {{ $plan['total'] }} GB</small>
</div>

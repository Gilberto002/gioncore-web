<div class="directory">
@foreach($links as $label=>$link)
<div class="linkcard"><a href="{{ $link }}" target="_blank" rel="noopener noreferrer">{{ $label }} ↗</a>
<button type="button" class="copy" aria-label="Copiar enlace de {{ $label }}">Copiar</button>
<small>{{ $link }}</small></div>
@endforeach
</div>

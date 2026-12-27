<section id="municipios" class="page">
<div class="row"><h1>Ayuntamientos</h1><button class="primary" onclick="editProject({category:'Ayuntamiento'})">＋ Añadir sitio</button></div>
@forelse($municipalities as $domain=>$sites)
@php
    $sinaxtla = $domain === 'ayuntamientosinaxtla.com';
    $title = $sinaxtla ? 'San Andrés Sinaxtla' : $sites->first()->name;
    $expiry = collect($infra['contracts'] ?? [])->first(fn($item) => $item[1] === $domain);
@endphp
<article class="box town">
<div class="row">
<div><div class="eyebrow">{{ $sinaxtla ? 'Oaxaca · México' : 'Portal municipal' }}</div><h2>{{ $title }}</h2>
@if(!str_starts_with($domain,'site-'))<p>{{ $domain }}</p>@endif</div>
@if($expiry && $expiry[2])<a href="#fechas">Dominio · {{ date('d/m/Y',strtotime($expiry[2])) }} →</a>@endif
</div>
@foreach($sites as $site)
@php
    $base = rtrim($site->url ?? '', '/');
    $desk = $sinaxtla && str_ends_with($base, '/ventanilla');
    $portal = $sinaxtla && !trim(parse_url($base, PHP_URL_PATH) ?? '', '/');
    $links = [];
    if ($base) $links[$portal ? 'Página principal' : ($desk ? 'Abrir ventanilla' : 'Abrir sitio')] = $site->url;
    if ($site->admin_url) $links['Acceso del personal'] = $site->admin_url;
    if ($portal) $links += ['Trámites'=>$base.'/#tramites','Transparencia'=>$base.'/#transparencia','Contacto'=>$base.'/#contacto'];
    if ($desk) $links += ['Aplicación municipal'=>$base.'/app','Avisos y noticias'=>$base.'/avisos','Consultar folio'=>$base.'/seguimiento','Catálogo de trámites'=>$base.'/#catalogo'];
@endphp
<div class="row divider"><div class="actions"><h3>{{ $portal ? 'Portal institucional' : $site->name }}</h3>
<span class="pill {{ $site->status==='Activo'?'ok':'' }}">{{ $site->status }}</span></div>
<button onclick="editProject({{ Js::from($site) }})">Editar</button></div>
@if($site->notes && $site->notes!==$title)<p>{{ $site->notes }}</p>@endif
@include('panel.directory')
@if($desk)
<details><summary>Trámites individuales · 10</summary>
@php
    $links = [];
    foreach ([
        'cita-ayuntamiento'=>'Cita con el Ayuntamiento',
        'constancia-identidad-origen'=>'Constancia de identidad u origen',
        'constancia-residencia'=>'Constancia de residencia',
        'constancia-vecindad'=>'Constancia de vecindad',
        'consulta-predial'=>'Consulta de predial',
        'copias-certificadas'=>'Copias certificadas',
        'licencia-funcionamiento'=>'Licencia de funcionamiento',
        'permiso-evento'=>'Permiso para eventos',
        'reporte-servicios-publicos'=>'Reporte de servicios públicos',
        'solicitud-ciudadana'=>'Solicitud ciudadana',
    ] as $slug=>$label) $links[$label] = $base.'/tramites/'.$slug;
@endphp
@include('panel.directory')
</details>
<div class="divider"><h3>Actividad de ventanilla</h3>
@if(isset($municipal['error']))<p>Base de datos municipal · {{ $municipal['error'] }}</p>
@else @foreach($municipal as $label=>$count)<p>{{ $label }} · {{ $count }}</p>@endforeach @endif
</div>
@endif
@endforeach
</article>
@empty<p class="empty">Agrega un sitio para crear tu primera ficha municipal.</p>@endforelse
</section>

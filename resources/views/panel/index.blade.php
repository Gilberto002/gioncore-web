@extends('panel.layout')
@section('content')
<aside>
@include('panel.brand')
<nav aria-label="Secciones">
@foreach([
    ['inicio','Resumen','M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
    ['proyectos','Proyectos','M3 5h7l2 3h9v12H3z'],
    ['suscripciones','Suscripciones','M2 5h20v14H2z M2 10h20 M6 15h4'],
    ['municipios','Ayuntamientos','M2 9l10-6 10 6z M5 12v6 M12 12v6 M19 12v6 M2 21h20'],
    ['infraestructura','Infraestructura','M3 3h18v7H3z M3 14h18v7H3z M6 6.5h2 M6 17.5h2']
] as [$id,$title,$path])
<a href="#{{ $id }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>{{ $title }}</a>
@endforeach
</nav>
<form method="post" action="/admin/salir">@csrf<button>Cerrar sesión</button></form>
</aside>
<main><div>
@if(session('message'))<div class="success" role="status">{{ session('message') }}</div>@endif
<section id="inicio" class="page"><div class="row">
<div><div class="eyebrow">Administración</div><h1>Resumen general</h1></div>
<button class="primary" onclick="editProject()">＋ Nuevo proyecto</button>
</div>
<div class="grid">
<div class="box metric">Proyectos activos<b>{{ $projects->where('status','Activo')->count() }}</b><small>De {{ $projects->count() }} registrados</small></div>
@foreach($subscriptions as $product => $report)
<div class="box metric" style="--accent:{{ $loop->first?'#0ca78d':'#8257d7' }}">{{ $product }}
@if(isset($report['error']))<b>—</b><small>{{ $report['error'] }}</small>
@else<b>{{ count($report['rows']) }}</b><small>Suscripciones · {{ $report['rows']->where('label','Activa')->count() }} activas</small>@endif
</div>
@endforeach
<div class="box metric" style="--accent:#ec9943">Ayuntamientos<b>{{ $municipalities->count() }}</b><small>Municipios registrados</small></div>
</div>
<div class="split">
<article class="box"><div class="row"><h2>Proyectos por tipo</h2><a href="#proyectos">Ver todos →</a></div>
@foreach($projects->groupBy('category') as $category=>$items)
<a class="row category" href="{{ $category==='Ayuntamiento'?'#municipios':'#proyectos' }}" data-type="{{ $category }}">
<span>{{ ['SaaS'=>'Plataformas SaaS','Sistema'=>'Sistemas','Sitio web'=>'Sitios web','Ayuntamiento'=>'Sitios municipales'][$category] ?? $category }}</span><span class="pill">{{ count($items) }}</span></a>
@endforeach
@foreach($municipalities as $domain=>$sites)
<a class="townShortcut" href="#municipios">{{ $domain==='ayuntamientosinaxtla.com'?'San Andrés Sinaxtla':$sites->first()->name }} · Ver ligas ↗</a>
@endforeach
</article>
@if($infra)
<article class="box"><div class="row"><h2>Infraestructura</h2><a href="#planes">Ver recursos →</a></div>
<small>{{ $infra['provider'] }} · Corte del {{ date('d/m/Y',strtotime($infra['review'])) }}</small>
@foreach($infra['plans'] as $plan)
<div class="overview"><b>{{ $plan['name'] }}</b>@include('panel.meter')</div>
@endforeach
</article>
@endif
</div>
@if($next)
<a href="#fechas" class="row renewal"><span><small>Próximo vencimiento registrado</small><br><b>{{ $next[1] }}</b></span><span>{{ date('d/m/Y',strtotime($next[2])) }} →</span></a>
@endif
</section>
<section id="proyectos" class="page">
<div class="row"><h1>Proyectos</h1><button class="primary" onclick="editProject()">＋ Nuevo proyecto</button></div><div class="row"><div class="tools">
<input type="search" placeholder="Buscar proyecto…" aria-label="Buscar proyecto">
<select id="typeFilter" aria-label="Tipo de proyecto"><option value="">Todos los tipos</option>
@foreach($projects->pluck('category')->unique() as $category)<option>{{ $category }}</option>@endforeach
</select>
<select aria-label="Estado del proyecto"><option value="">Todos los estados</option>
@foreach($projects->pluck('status')->unique() as $status)<option>{{ $status }}</option>@endforeach
</select></div></div>
<div class="box scroll"><table><thead><tr><th>Proyecto</th><th>Tipo</th><th>Estado interno</th><th>Accesos</th><th></th></tr></thead><tbody>
@foreach($projects->sortBy('category') as $project)
<tr data-type="{{ $project->category }}" data-filter="{{ $project->status }}"><td><div class="actions"><span class="tag">{{ mb_strtoupper(mb_substr($project->name,0,2)) }}</span><div><b>{{ $project->name }}</b><small>{{ $project->notes }}</small></div></div></td>
<td>{{ $project->category }}</td><td><span class="pill {{ $project->status==='Activo'?'ok':'' }}">{{ $project->status }}</span></td>
<td>@if($project->category==='Ayuntamiento')<a href="#municipios">Ver ficha →</a>@else @include('panel.links') @endif</td>
<td><button onclick="editProject({{ Js::from($project) }})">Editar</button></td></tr>
@endforeach
</tbody></table><p class="empty" hidden>Sin proyectos para este filtro.</p></div>
</section>
<section id="suscripciones" class="page">
<div class="row"><h1>Suscripciones</h1><div class="tools">
<input type="search" placeholder="Empresa, plan o estado…" aria-label="Buscar suscripción">
<select aria-label="Producto"><option value="">Todos los productos</option><option>NOM-035</option><option>Asistencia Pro</option></select>
</div></div>
@foreach($subscriptions as $product => $report)
@if(isset($report['error']))<p class="warn">{{ $product }} · {{ $report['error'] }}</p>@endif
@endforeach
@if(isset($subscriptions['NOM-035']['rows']) || isset($subscriptions['Asistencia Pro']['rows']))
<div class="box scroll"><table><thead><tr><th>Empresa</th><th>Producto</th><th>Plan</th><th>Estado</th><th>Fin de prueba o periodo</th></tr></thead><tbody>
@foreach($subscriptions as $product => $report)
@foreach($report['rows'] ?? [] as $sub)
<tr data-filter="{{ $product }}"><td><b>{{ $sub->company ?? 'Sin empresa' }}</b></td><td>{{ $product }}</td><td>{{ $sub->plan ?? 'Sin plan' }}</td>
<td><span class="pill {{ $sub->label==='Activa'?'ok':'' }}">{{ $sub->label }}</span>
@if(!empty($sub->cancel_at_period_end))<small>Cancelación al finalizar</small>@endif
@if(!empty($sub->cancelled_at))<small>Cancelación {{ substr($sub->cancelled_at,0,10) }}</small>@endif</td>
<td>{{ $sub->expiry }}</td></tr>
@endforeach
@endforeach
</tbody></table><p class="empty" hidden>Sin suscripciones para este filtro en las fuentes conectadas.</p></div>
@endif
</section>
@include('panel.municipalities')
@include('panel.infrastructure')
</div></main>
<dialog id="editor" aria-labelledby="formTitle">
<form method="post">@csrf
<div class="row"><h2 id="formTitle"></h2><button type="button" onclick="editor.close()">Cerrar</button></div>
@if($errors->any())<p class="warn" role="alert">{{ $errors->first() }}</p>@endif
<input type="hidden" name="id">
<label>Nombre<input name="name" required maxlength="120"></label>
<label>Tipo<input name="category" list="types" required maxlength="60"></label>
<datalist id="types"><option>SaaS</option><option>Ayuntamiento</option><option>Sistema</option></datalist>
<label>Sitio web<input type="url" name="url" placeholder="https://"></label>
<label>Acceso administrativo<input type="url" name="admin_url" placeholder="https://"></label>
<label>Estado interno<select name="status">@foreach(['Activo','En desarrollo','En pausa','Archivado'] as $state)<option>{{ $state }}</option>@endforeach</select></label>
<label>Notas<textarea name="notes" maxlength="2000"></textarea></label>
<small>El estado solo afecta al directorio de GionCore.</small>
<div><button class="primary">Guardar proyecto</button></div>
</form></dialog>
<script>
const editor=document.querySelector('#editor'), form=editor.querySelector('form');
function editProject(project={}) {
    form.reset();
    const id=Number(project.id)||0;
    form.action='/admin/proyectos'+(id?'/'+id:'');
    document.querySelector('#formTitle').textContent=id?'Editar proyecto':'Nuevo proyecto';
    for(const field of ['id','name','category','url','admin_url','status','notes']){
        if(project[field]!=null) form.elements[field].value=project[field];
    }
    editor.showModal();
}
@unless($errors->isEmpty())
editProject({{ Js::from(old()) }});
@endunless
const typeFilter=document.querySelector('#typeFilter');
for(const section of document.querySelectorAll('#proyectos,#suscripciones')){
    const search=section.querySelector('input'), filter=section.querySelector('select:not(#typeFilter)');
    if(!section.querySelector('tbody')) continue;
    function refresh(){
        const query=search.value.trim().toLowerCase();
        let count=0;
        for(const row of section.querySelectorAll('tbody tr')){
            const otherType=section.id==='proyectos' && typeFilter.value && row.dataset.type!==typeFilter.value;
            row.hidden=otherType||(filter.value && filter.value!==row.dataset.filter)||!row.textContent.toLowerCase().includes(query);
            if(!row.hidden) count++;
        }
        section.querySelector('.empty').hidden=count>0;
    }
    search.oninput=filter.onchange=refresh;
    if(section.id==='proyectos') typeFilter.onchange=refresh;
    refresh();
}
for(const link of document.querySelectorAll('a[data-type],a[href="#proyectos"]')){
    link.onclick=()=>{
        typeFilter.value=link.dataset.type||'';
        document.querySelector('#proyectos input').value='';
        document.querySelector('#proyectos select:not(#typeFilter)').value='';
        typeFilter.onchange();
    };
}
for(const button of document.querySelectorAll('.copy')){
    button.onclick=async()=>{
        const url=button.previousElementSibling.href;
        try {
            await navigator.clipboard.writeText(url);
            button.textContent='Copiado ✓';
            setTimeout(()=>button.textContent='Copiar',1800);
        } catch {
            window.prompt('Copia el enlace',url);
        }
    };
}
function navigate(){
    const id=location.hash.slice(1);
    const sheets=[...document.querySelectorAll('.sheet')];
    const sheet=sheets.find(el=>el.id===id);
    const page=sheet?'infraestructura':(document.getElementById(id)?.classList.contains('page')?id:'inicio');
    for(const el of document.querySelectorAll('.page')) el.hidden=el.id!==page;
    for(const el of sheets) el.hidden=el!==(sheet||sheets[0]);
    for(const a of document.querySelectorAll('nav a,.switches a')){
        const selected=a.hash==='#'+(a.closest('nav')?page:(sheet?.id||'planes'));
        a.classList.toggle('selected',selected);
        if(selected) a.setAttribute('aria-current','page'); else a.removeAttribute('aria-current');
    }
    window.scrollTo(0,0);
}
window.addEventListener('hashchange',navigate);
navigate();
</script>
@endsection

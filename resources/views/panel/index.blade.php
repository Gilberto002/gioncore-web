@extends('panel.layout')
@section('content')
<aside>
@include('panel.brand')
<nav aria-label="Secciones">
@foreach([
    ['inicio','Resumen','M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
    ['proyectos','Proyectos','M3 5h7l2 3h9v12H3z'],
    ['suscripciones','Suscripciones','M2 5h20v14H2z M2 10h20 M6 15h4'],
    ['municipios','Ayuntamientos','M2 9l10-6 10 6z M5 12v6 M12 12v6 M19 12v6 M2 21h20']
] as [$id,$title,$path])
<a href="#{{ $id }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>{{ $title }}</a>
@endforeach
</nav>
<form method="post" action="/admin/salir">@csrf<button>Cerrar sesión</button></form>
</aside>
<main id="inicio"><div>
@if(session('message'))<div class="success" role="status">{{ session('message') }}</div>@endif
<div class="row">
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
<div class="box metric" style="--accent:#ec9943">Ayuntamientos<b>{{ $projects->where('category','Ayuntamiento')->count() }}</b><small>Sitios registrados</small></div>
</div>
<section id="proyectos">
<div class="row"><h2>Proyectos</h2><div class="tools">
<input type="search" placeholder="Buscar proyecto…" aria-label="Buscar proyecto">
<select aria-label="Estado del proyecto"><option value="">Todos los estados</option>
@foreach($projects->pluck('status')->unique() as $status)<option>{{ $status }}</option>@endforeach
</select></div></div>
<div class="box scroll"><table><thead><tr><th>Proyecto</th><th>Tipo</th><th>Estado interno</th><th>Accesos</th><th></th></tr></thead><tbody>
@foreach($projects as $project)
<tr data-filter="{{ $project->status }}"><td><div class="actions"><span class="tag">{{ mb_strtoupper(mb_substr($project->name,0,2)) }}</span><div><b>{{ $project->name }}</b><small>{{ $project->notes }}</small></div></div></td>
<td>{{ $project->category }}</td><td><span class="pill {{ $project->status==='Activo'?'ok':'' }}">{{ $project->status }}</span></td>
<td>@include('panel.links')</td>
<td><button onclick="editProject({{ Js::from($project) }})">Editar</button></td></tr>
@endforeach
</tbody></table><p class="empty" hidden>Sin proyectos para este filtro.</p></div>
</section>
<section id="suscripciones">
<div class="row"><h2>Suscripciones</h2><div class="tools">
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
<section id="municipios">
<div class="row"><h2>Ayuntamientos</h2><button onclick="editProject({category:'Ayuntamiento'})">＋ Añadir sitio</button></div>
<div class="grid sites">
@foreach($projects->where('category','Ayuntamiento') as $project)
<div class="box"><div class="row"><span class="pill">{{ $project->status }}</span><button onclick="editProject({{ Js::from($project) }})">Editar</button></div>
<h3>{{ $project->name }}</h3>@include('panel.links')</div>
@endforeach
<div class="box"><div class="eyebrow">Actividad de ventanilla</div>
@foreach($municipal as $key => $value)
@if($key==='error')<p>{{ $value }}</p>@else<div class="row"><p>{{ $key }}</p><b>{{ $value }}</b></div>@endif
@endforeach
</div></div>
</section>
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
document.querySelectorAll('section:has(table)').forEach(section=>{
    const search=section.querySelector('input'), filter=section.querySelector('select');
    function refresh(){
        const query=search.value.trim().toLowerCase();
        let count=0;
        section.querySelectorAll('tbody tr').forEach(row=>{
            row.hidden=(filter.value && filter.value!==row.dataset.filter)||!row.textContent.toLowerCase().includes(query);
            if(!row.hidden) count++;
        });
        section.querySelector('.empty').hidden=count>0;
    }
    search.oninput=filter.onchange=refresh;
    refresh();
});
function highlight(){
    document.querySelectorAll('nav a').forEach(a=>a.classList.toggle('selected',a.hash===(location.hash||'#inicio')));
}
window.addEventListener('hashchange',highlight);
highlight();
</script>
@endsection

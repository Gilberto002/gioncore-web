<section id="infraestructura" class="page">
<div class="row"><h1>Infraestructura</h1>
@if($infra)<a class="primary" href="https://hpanel.hostinger.com/" target="_blank" rel="noreferrer">Abrir hPanel ↗</a>@endif
</div>
@if(!$infra)
<p class="warn">No hay un informe de infraestructura disponible.</p>
@else
<p class="subtitle">{{ $infra['provider'] }} · Informe al {{ date('d/m/Y',strtotime($infra['review'])) }} · Consumo registrado en esa fecha</p>
<div class="switches" aria-label="Tipo de recurso">
@foreach(['planes'=>'Alojamiento y VPS','fechas'=>'Vencimientos','correo'=>'Correo empresarial','capacidad'=>'Capacidad comercial'] as $key=>$label)
<a href="#{{ $key }}">{{ $label }}</a>
@endforeach
</div>
<div id="planes" class="sheet split">
@foreach($infra['plans'] as $plan)
<article class="box resource">
<div class="eyebrow">{{ $loop->first ? 'Alojamiento web' : 'Servidor virtual' }}</div>
<h2>{{ $plan['name'] }}</h2><p>{{ $plan['use'] }}</p>
@include('panel.meter')
<div class="scroll"><table><thead><tr><th>Recurso</th><th>Plan</th><th>Uso</th><th>Libre</th></tr></thead>
<tbody>@foreach($plan['resources'] as $row)
<tr>@foreach($row as $value)<td>{{ $value }}</td>@endforeach</tr>
@endforeach</tbody></table></div>
<p class="footnote">{{ $plan['extra'] }}</p>
</article>
@endforeach
</div>
<div id="fechas" class="sheet box">
<div class="row"><h2>Calendario de servicios</h2>
@if($infra['auto'])<span class="pill ok">Renovación automática al corte</span>@endif</div>
<p class="subtitle">Las fechas corresponden al informe. Confirma en hPanel las renovaciones posteriores.</p>
<div class="scroll"><table><thead><tr><th>Servicio</th><th>Plan o dominio</th><th>Vencimiento</th><th>Seguimiento</th></tr></thead>
<tbody>
@foreach($infra['contracts'] as [$type,$name,$date])
<tr><td>{{ $type }}</td><td><b>{{ $name }}</b></td><td>{{ $date ? date('d/m/Y',strtotime($date)) : 'Sin fecha' }}</td>
<td>@if(!$date)<span class="pill">Pendiente</span>
@elseif($date < $today)<span class="warn">Verificar renovación</span>
@elseif($date === ($next[2] ?? null))<span class="pill ok">Próximo vencimiento</span>
@else Programado @endif</td></tr>
@endforeach
</tbody></table></div></div>
<div id="correo" class="sheet box"><div class="eyebrow">Correo empresarial</div><h2>Starter Business Email</h2>
<div class="limits">@foreach($infra['email'] as [$label,$limit])<div><p>{{ $label }}</p><b>{{ $limit }}</b></div>@endforeach</div></div>
<div id="capacidad" class="sheet">
<div class="split">@foreach($infra['plans'] as $plan)
<div class="box"><div class="eyebrow">{{ $plan['name'] }}</div><strong class="big">{{ $plan['estimate'] }}</strong><h2>{{ $plan['unit'] }}</h2></div>
@endforeach</div>
<article class="box summary"><h2>Estimación comercial</h2><p>Los rangos son orientativos y dependen del volumen de uso y la optimización de cada sistema.</p><p>{{ $infra['conclusion'] }}</p></article>
</div>
@endif
</section>

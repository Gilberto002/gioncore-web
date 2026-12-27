<div class="actions">
@if($project->url)<a href="{{ $project->url }}" target="_blank" rel="noreferrer">Sitio ↗</a>@else<small>Sin enlace</small>@endif
@if($project->admin_url)<a href="{{ $project->admin_url }}" target="_blank" rel="noreferrer">Administrar ↗</a>@endif
</div>

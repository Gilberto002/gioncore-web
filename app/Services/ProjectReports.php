<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProjectReports
{
    public function read(string $source): array
    {
        $url = config("panel.$source");
        if (!$url) {
            return ['error' => 'Sin configurar'];
        }

        try {
            config(["database.connections.$source" => ['url' => $url, 'prefix' => '']]);
            $db = DB::connection($source);
            if ($source === 'municipal') {
                return [
                    'Solicitudes' => $db->table('municipal_requests')->where('is_demo', false)->where('is_example', false)->count(),
                    'Avisos publicados' => $db->table('municipal_notices')->where('published_at', '<=', now())->count(),
                ];
            }

            $nom = $source === 'nom35';
            $rows = $db->table('subscriptions as s')
                ->leftJoin($nom ? 'companies as c' : 'tenants as c', 'c.id', '=', $nom ? 's.company_id' : 's.tenant_id')
                ->leftJoin('plans as p', 'p.id', '=', 's.plan_id')
                ->orderByDesc('s.created_at')
                ->get([$nom ? 'c.name as company' : 'c.legal_name as company', 'p.name as plan',
                    's.status', 's.trial_ends_at', 's.current_period_end',
                    $nom ? 's.cancelled_at' : 's.cancel_at_period_end']);

            foreach ($rows as $row) {
                $status = strtolower($row->status);
                $trial = in_array($status, ['trial', 'trialing']);
                $end = $trial ? ($row->trial_ends_at ?: $row->current_period_end) : $row->current_period_end;
                $row->expiry = $end ? date('d/m/Y', strtotime($end)) : '—';
                $row->label = match ($status) {
                    'trial', 'trialing' => $end && strtotime($end) < time() ? 'Prueba vencida' : 'En prueba',
                    'active' => 'Activa',
                    'past_due' => 'Pago vencido',
                    'canceled', 'cancelled' => 'Cancelada',
                    'expired' => 'Vencida',
                    'incomplete' => 'Incompleta',
                    'suspended' => 'Suspendida',
                    default => $row->status,
                };
            }

            return ['rows' => $rows];
        } catch (Throwable $error) {
            Log::warning('Consulta de proyecto fallida', ['source' => $source, 'code' => $error->getCode()]);
            return ['error' => 'Conexión no disponible'];
        }
    }
}

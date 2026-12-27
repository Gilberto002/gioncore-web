<?php

namespace App\Http\Controllers;

use App\Services\ProjectReports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PanelController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|string|max:255', 'password' => 'required|string']);
        $field = str_contains($data['email'], '@') ? 'email' : 'name';
        if (!Auth::attempt([$field => $data['email'], 'password' => $data['password'], 'is_admin' => true])) {
            return redirect('/admin')->withErrors(['email' => 'Usuario o contraseña incorrectos.']);
        }
        $request->session()->regenerate();
        return redirect('/admin');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin');
    }

    public function index(Request $request, ProjectReports $reports)
    {
        $headers = ['Cache-Control' => 'private, no-store', 'X-Robots-Tag' => 'noindex', 'X-Frame-Options' => 'DENY'];
        if (!$request->user()?->is_admin) {
            return response()->view('panel.login', [], 200, $headers);
        }

        $projects = DB::table('projects')->orderBy('id')->get();
        $municipalities = $projects->where('category', 'Ayuntamiento')->groupBy(
            fn ($site) => strtolower(preg_replace('/^www\./i', '', parse_url($site->url ?? '', PHP_URL_HOST) ?? '')) ?: 'site-'.$site->id
        );
        $inventory = config('panel.inventory');
        $infra = $inventory && is_readable($inventory) ? json_decode(file_get_contents($inventory), true) : null;
        $today = now('America/Mexico_City')->toDateString();
        $renewals = collect($infra['contracts'] ?? [])->filter(fn ($row) => $row[2] && $row[2] >= $today)->sortBy(2);

        return response()->view('panel.index', [
            'projects' => $projects,
            'municipalities' => $municipalities,
            'infra' => $infra,
            'today' => $today,
            'next' => $renewals->first(),
            'subscriptions' => ['NOM-035' => $reports->read('nom35'), 'Asistencia Pro' => $reports->read('asistencia')],
            'municipal' => $reports->read('municipal'),
        ], 200, $headers);
    }

    public function save(Request $request, ?int $id = null)
    {
        abort_unless($request->user()?->is_admin, 403);
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'category' => 'required|string|max:60',
            'url' => 'required_if:status,Activo|nullable|url:https|max:2048',
            'admin_url' => 'nullable|url:https|max:2048',
            'status' => ['required', Rule::in(['Activo', 'En desarrollo', 'En pausa', 'Archivado'])],
            'notes' => 'nullable|string|max:2000',
        ], ['url.*' => 'Usa un enlace HTTPS para el sitio activo.', 'admin_url.*' => 'Revisa el enlace de administración HTTPS.']);
        $data['updated_at'] = now();
        if ($id === null) {
            DB::table('projects')->insert($data + ['created_at' => now()]);
        } else {
            $project = DB::table('projects')->where('id', $id);
            abort_unless($project->exists(), 404);
            $project->update($data);
        }

        return redirect('/admin')->with('message', 'Proyecto guardado.');
    }
}

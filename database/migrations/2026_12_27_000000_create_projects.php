<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->text('url')->nullable();
            $table->text('admin_url')->nullable();
            $table->string('status')->default('Activo');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        foreach ([
            ['NOM-035', 'SaaS', 'https://nom35.gioncore.com/', 'https://nom35.gioncore.com/admin/login'],
            ['Asistencia Pro', 'SaaS', 'https://asistencia.gioncore.com/', 'https://asistencia.gioncore.com/platform'],
            ['San Andrés Sinaxtla', 'Ayuntamiento', 'https://ayuntamientosinaxtla.com/', null],
            ['Ventanilla municipal', 'Ayuntamiento', null, null],
            ['Facturación', 'Sistema', 'https://concilia.gioncore.com/', null],
        ] as [$name, $category, $url, $admin_url]) {
            DB::table('projects')->insert(compact('name', 'category', 'url', 'admin_url') + [
                'status' => $url ? 'Activo' : 'En desarrollo', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Grupo de cada área principal (Penal y empresas, Prevención…): ordena la portada y el menú.
 * En el hosting sin terminal la columna la crea juricorp_actualizacion.sql; por eso se revisa antes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('areas', 'grupo')) {
            Schema::table('areas', function (Blueprint $table) {
                $table->string('grupo', 80)->nullable()->after('parent_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('areas', 'grupo')) {
            Schema::table('areas', function (Blueprint $table) {
                $table->dropColumn('grupo');
            });
        }
    }
};

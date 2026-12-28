<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function(Blueprint $t){
            $t->string('rol')->default('consulta');
            $t->boolean('activo')->default(true);
            $t->unique('name');
        });
        Schema::create('vacantes',function(Blueprint $t){
            $t->id();
            $t->foreignId('empresa_id')->constrained('empresas');
            $t->foreignId('rubro_id')->constrained('rubros');
            $t->string('titulo');
            $t->string('localidad');
            $t->text('requisitos')->nullable();
            $t->unsignedInteger('cupos');
            $t->boolean('cerrada')->default(false);
            $t->timestamps();
        });
        Schema::create('candidaturas',function(Blueprint $t){
            $t->id();
            $t->foreignId('vacante_id')->constrained('vacantes');
            $t->foreignId('postulante_id')->constrained('postulantes');
            $t->string('estado');
            $t->timestamps();
            $t->unique(['vacante_id','postulante_id']);
        });
        Schema::create('movimientos',function(Blueprint $t){
            $t->id();
            $t->foreignId('candidatura_id')->constrained('candidaturas');
            $t->foreignId('user_id')->constrained('users');
            $t->string('estado')->index();
            $t->string('nota',500)->nullable();
            $t->timestamps();
        });
        Schema::create('auditoria',function(Blueprint $t){
            $t->id();
            $t->foreignId('user_id')->constrained('users');
            $t->string('accion');
            $t->string('referencia')->nullable();
            $t->timestamp('fecha');
        });
    }
    public function down(): void
    {
        foreach(['auditoria','movimientos','candidaturas','vacantes'] as $table) Schema::dropIfExists($table);
        Schema::table('users',function(Blueprint $t){
            $t->dropUnique(['name']);
            $t->dropColumn(['rol','activo']);
        });
    }
};

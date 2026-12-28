<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up():void
    {
        Schema::table('empresas',function(Blueprint $t){
            $t->boolean('portal')->default(false);
            $t->string('correo_verificado')->nullable();
        });
        Schema::table('postulantes',function(Blueprint $t){
            $t->boolean('portal')->default(false);
            $t->timestamp('autoriza_cv')->nullable();
        });
        Schema::create('envios_cv',function(Blueprint $t){
            $t->id();
            $t->foreignId('user_id')->constrained('users');
            $t->unsignedBigInteger('empresa_id');
            $t->string('destino');
            $t->json('perfiles');
            $t->string('estado');
            $t->uuid('token')->unique();
            $t->timestamps();
        });
    }
    public function down():void
    {
        Schema::dropIfExists('envios_cv');
        Schema::table('empresas',fn(Blueprint $t)=>$t->dropColumn(['portal','correo_verificado']));
        Schema::table('postulantes',fn(Blueprint $t)=>$t->dropColumn(['portal','autoriza_cv']));
    }
};

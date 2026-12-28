<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { $this->change(true); }
    public function down(): void { $this->change(false); }

    private function change(bool $nullable): void
    {
        Schema::table('postulantes',function(Blueprint $t) use ($nullable){
            $t->string('telefono',20)->nullable($nullable)->change();
            $t->string('domicilio',250)->nullable($nullable)->change();
            $t->string('localidad',250)->nullable($nullable)->change();
            $t->date('fecha_nacimiento')->nullable($nullable)->change();
        });
    }
};

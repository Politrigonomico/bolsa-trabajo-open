<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('postulantes', function (Blueprint $table) {
            $table->dropColumn('tipo_carnet');
        });
    }

    public function down()
    {
        Schema::table('postulantes', function (Blueprint $table) {
            $table->string('tipo_carnet', 100)->nullable();
        });
    }
};

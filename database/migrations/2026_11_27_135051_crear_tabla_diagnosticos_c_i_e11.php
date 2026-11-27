<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('diagnosticos_cie11', function (Blueprint $table) {
            $table->id();
            $table->string('letra', 5);              
            $table->string('codigo', 30)->unique();
            $table->string('diagnostico', 500);     
            $table->string('capitulo', 5)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('diagnosticos_cie11');
    }
};
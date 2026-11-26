<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('citas_objetivo', function (Blueprint $table) {
            $table->string('ape')->nullable()->after('ca_125');
        });
    }

    public function down()
    {
        Schema::table('citas_objetivo', function (Blueprint $table) {
            $table->dropColumn('ape');
        });
    }
};

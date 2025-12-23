<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS core'); // no se si otro proyecto use este schema

        // SOLO SE DEBE CREAR UNA VEZ
        if (!Schema::hasTable('core.cities')) {
            Schema::create('core.cities', function (Blueprint $table) {
                $table->id();

                $table->string('name');
                $table->double('latitude');
                $table->double('longitude');

                $table->foreignId('codigo_state')->constrained('core.states','codigo_state')->onDelete("cascade")->onUpdate("cascade");
                $table->foreignId('cod_country')->constrained('core.countries','cod_country')->onDelete("cascade")->onUpdate("cascade");
                $table->timestamps();
            });
        }
    }

    // public function down()
    // {
    //     Schema::dropIfExists('cities');
    // }
};

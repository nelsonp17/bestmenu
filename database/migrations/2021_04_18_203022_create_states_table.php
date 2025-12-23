<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS core'); // no se si otro proyecto use este schema

        // SOLO SE DEBE CREAR UNA VEZ
        if (!Schema::hasTable('core.states')) {
            Schema::create('core.states', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('codigo_state')->unique();;
                $table->string('state_code');
                $table->double('latitude');
                $table->double('longitude');
                $table->foreignId('cod_country')->constrained('core.countries','cod_country')->onDelete("cascade")->onUpdate("cascade");

                $table->timestamps();
            });
        }

    }

    // NUNCA DEBE RECREARSE SI YA EXISTEN
    // public function down()
    // {
    //     Schema::dropIfExists('states');
    // }
};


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
        if (!Schema::hasTable('core.countries')) {
            Schema::create('core.countries', function (Blueprint $table) {
                $table->id();
                $table->integer('cod_country')->unique();
                $table->string('name_en');
                $table->string('name_es');
                $table->string('iso3',3);
                $table->string('iso2',2);
                $table->double('latitude');
                $table->double('longitude');
                $table->string('name_native');
                $table->boolean('enable')->default(false);
                $table->string("logo")->nullable();

                $table->timestamps();
            });
        }

    }

    // NUNCA DEBE RECREARSE SI YA EXISTEN
    // public function down()
    // {
    //     Schema::dropIfExists('countries');
    // }
};


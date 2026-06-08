<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labo_times', function (Blueprint $table) {
            $table->id();

            // 🔗 relation avec operation
            $table->foreignId('operation_id')
                  ->constrained()
                  ->onDelete('cascade');

            //  heure (07, 09...)
            $table->string('heure');

            // analyses
            $table->float('p2o5')->nullable();
            $table->float('se')->nullable();
            $table->float('h2o')->nullable();
            $table->float('acide')->nullable();

            // granulométrie
            $table->float('mm4')->nullable();
            $table->float('mm315')->nullable();
            $table->float('mm25')->nullable();
            $table->float('mm2')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('labo_times');
    }
};
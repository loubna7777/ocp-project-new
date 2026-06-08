<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('operations', function (Blueprint $table) {

            $table->dropColumn([
                'p2o5',
                'se',
                'al',
                'fe2o3',
                'h2o',
                'param_extra'
            ]);

        });
    }

    public function down(): void
    {
        Schema::table('operations', function (Blueprint $table) {

            $table->double('p2o5')->nullable();
            $table->double('se')->nullable();
            $table->double('al')->nullable();
            $table->double('fe2o3')->nullable();
            $table->double('h2o')->nullable();
            $table->double('param_extra')->nullable();

        });
    }
};
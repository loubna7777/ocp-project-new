<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('operations', function (Blueprint $table) {

            //  P2O5
            if (!Schema::hasColumn('operations', 'p2o5_ln_105')) {
                $table->double('p2o5_ln_105')->nullable();
                $table->double('p2o5_ln_111')->nullable();
                $table->double('p2o5_ln_101')->nullable();

                $table->double('p2o5_ls_106')->nullable();
                $table->double('p2o5_ls_112')->nullable();
                $table->double('p2o5_ls_104')->nullable();
            }

            //  SE
            if (!Schema::hasColumn('operations', 'se_ln_105')) {
                $table->double('se_ln_105')->nullable();
                $table->double('se_ln_111')->nullable();
                $table->double('se_ln_101')->nullable();

                $table->double('se_ls_106')->nullable();
                $table->double('se_ls_112')->nullable();
                $table->double('se_ls_104')->nullable();
            }

            //  AL
            if (!Schema::hasColumn('operations', 'al_ln_105')) {
                $table->double('al_ln_105')->nullable();
                $table->double('al_ln_111')->nullable();
                $table->double('al_ln_101')->nullable();

                $table->double('al_ls_106')->nullable();
                $table->double('al_ls_112')->nullable();
                $table->double('al_ls_104')->nullable();
            }

          
        });
    }

    public function down(): void
    {
        Schema::table('operations', function (Blueprint $table) {

            $columns = [
                'p2o5_ln_105','p2o5_ln_111','p2o5_ln_101',
                'p2o5_ls_106','p2o5_ls_112','p2o5_ls_104',

                'se_ln_105','se_ln_111','se_ln_101',
                'se_ls_106','se_ls_112','se_ls_104',

                'al_ln_105','al_ln_111','al_ln_101',
                'al_ls_106','al_ls_112','al_ls_104',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('operations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
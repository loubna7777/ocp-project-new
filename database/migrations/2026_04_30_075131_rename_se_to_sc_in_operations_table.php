<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('operations', function (Blueprint $table) {

            // LN
            $table->renameColumn('se_ln_105', 'sc_ln_105');
            $table->renameColumn('se_ln_111', 'sc_ln_111');
            $table->renameColumn('se_ln_101', 'sc_ln_101');

            // LS
            $table->renameColumn('se_ls_106', 'sc_ls_106');
            $table->renameColumn('se_ls_112', 'sc_ls_112');
            $table->renameColumn('se_ls_104', 'sc_ls_104');

        });
    }

    public function down(): void
    {
        Schema::table('operations', function (Blueprint $table) {

            // رجوع كيف كان
            $table->renameColumn('sc_ln_105', 'se_ln_105');
            $table->renameColumn('sc_ln_111', 'se_ln_111');
            $table->renameColumn('sc_ln_101', 'se_ln_101');

            $table->renameColumn('sc_ls_106', 'se_ls_106');
            $table->renameColumn('sc_ls_112', 'se_ls_112');
            $table->renameColumn('sc_ls_104', 'se_ls_104');

        });
    }
};
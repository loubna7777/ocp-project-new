<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {

            //  add name only if not exists
            if (!Schema::hasColumn('stocks', 'name')) {
                $table->string('name')->after('id');
            }

            //  add quantity only if not exists
            if (!Schema::hasColumn('stocks', 'quantity')) {
                $table->integer('quantity')->default(0)->after('name');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {

            if (Schema::hasColumn('stocks', 'name')) {
                $table->dropColumn('name');
            }

            if (Schema::hasColumn('stocks', 'quantity')) {
                $table->dropColumn('quantity');
            }

        });
    }
};
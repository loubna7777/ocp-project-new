<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('operations', 'status')) {
            Schema::table('operations', function (Blueprint $table) {
                $table->string('status')->default('pending')->after('updated_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('operations', 'status')) {
            Schema::table('operations', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
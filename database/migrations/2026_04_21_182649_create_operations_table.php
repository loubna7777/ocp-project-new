<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
            $table->id();

            // 👤 Production
            $table->string('nom_agent_prod');
            $table->string('prenom_agent_prod');
            $table->string('nom_operateur_oksa');
            $table->string('prenom_operateur_oksa');

            $table->date('date_controle');
            $table->time('heure_controle');

            // 📍 place (optional)
            $table->enum('place', ['L-N', 'L-S'])->nullable();

            // 🧪 TS stations
            $table->enum('ts106', ['Fait', 'Non fait'])->default('Non fait');
            $table->enum('ts112', ['Fait', 'Non fait'])->default('Non fait');
            $table->enum('ts104', ['Fait', 'Non fait'])->default('Non fait');

            $table->enum('ts105', ['Fait', 'Non fait'])->default('Non fait');
            $table->enum('ts111', ['Fait', 'Non fait'])->default('Non fait');
            $table->enum('ts101', ['Fait', 'Non fait'])->default('Non fait');

            // 📊 Analyses OKSA
            $table->double('p2o5')->nullable();
            $table->double('se')->nullable();
            $table->double('al')->nullable();
            $table->double('fe2o3')->nullable();
            $table->double('h2o')->nullable();

            $table->double('param_extra')->nullable();

            // 📦 samples (heure analysis)
            $table->json('samples')->nullable();

            // 📌 status
            $table->enum('status', ['pending', 'completed'])->default('pending');

            // 🔔 tracking admin
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
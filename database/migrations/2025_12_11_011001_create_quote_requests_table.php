<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('from_address');
            $table->string('to_address');
            $table->date('move_date')->nullable();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('phone');
            $table->string('email');
            $table->string('partner')->nullable();
            $table->boolean('accept_terms')->default(false);

            // Champs du simulateur
            $table->integer('surface')->nullable();
            $table->string('type_depart')->nullable();
            $table->string('type_arrivee')->nullable();
            $table->string('ascenseur_depart')->nullable();
            $table->string('ascenseur_arrivee')->nullable();
            $table->string('charge')->nullable();
            $table->integer('etages_depart')->nullable();
            $table->integer('etages_arrivee')->nullable();
            $table->string('monte_depart')->nullable();
            $table->string('monte_arrivee')->nullable();
            $table->string('formule')->nullable();
            $table->decimal('prix_estime', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};


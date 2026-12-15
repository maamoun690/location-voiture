<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voiture_id')->constrained()->cascadeOnDelete();
            $table->string('nom');
            $table->string('telephone');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->text('message')->nullable();
            $table->string('statut')->default('nouvelle');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
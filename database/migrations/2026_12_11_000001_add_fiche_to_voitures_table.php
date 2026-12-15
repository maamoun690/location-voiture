<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voitures', function (Blueprint $table) {
            $table->unsignedSmallInteger('annee')->nullable();
            $table->string('carburant', 30)->nullable();
            $table->string('boite', 30)->nullable();
            $table->unsignedTinyInteger('places')->nullable();
            $table->unsignedTinyInteger('portes')->nullable();
            $table->unsignedTinyInteger('bagages')->nullable();
            $table->boolean('climatisation')->nullable();
            $table->string('couleur', 30)->nullable();
            $table->string('puissance', 30)->nullable();
            $table->unsignedInteger('kilometrage')->nullable();
            $table->string('km_inclus', 50)->nullable();
            $table->string('etat', 20)->nullable();
            $table->date('dernier_entretien')->nullable();
            $table->decimal('caution', 8, 2)->nullable();
            $table->text('options')->nullable();
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('voitures', function (Blueprint $table) {
            $table->dropColumn(['annee', 'carburant', 'boite', 'places', 'portes', 'bagages', 'climatisation', 'couleur', 'puissance', 'kilometrage', 'km_inclus', 'etat', 'dernier_entretien', 'caution', 'options', 'description']);
        });
    }
};
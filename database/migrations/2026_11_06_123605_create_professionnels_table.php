<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professionnels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('metier_id')->constrained('metiers')->restrictOnDelete();
            $table->foreignId('commune_id')->constrained('communes')->restrictOnDelete();
            $table->string('nom_commercial');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('telephone', 20);
            $table->string('whatsapp', 20)->nullable();
            $table->string('email_contact')->nullable();
            $table->string('adresse')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedTinyInteger('annees_experience')->nullable();
            $table->string('photo_profil')->nullable();
            $table->boolean('disponible')->default(true);
            $table->string('statut', 20)->default('en_attente')->index();
            $table->timestamps();

            $table->unique('user_id');
            $table->index(['metier_id', 'commune_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professionnels');
    }
};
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
        Schema::create('modification_history', function (Blueprint $table) {
            $table->id();
            $table->string('model_type'); // Type de modèle (Event, Inscription, etc.)
            $table->unsignedBigInteger('model_id'); // ID de l'enregistrement modifié
            $table->string('action'); // create, update, delete
            $table->json('old_values')->nullable(); // Anciennes valeurs
            $table->json('new_values')->nullable(); // Nouvelles valeurs
            $table->text('description')->nullable(); // Description de la modification
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Utilisateur qui a fait la modification
            $table->string('user_name'); // Nom de l'utilisateur (pour historique)
            $table->string('user_role'); // Rôle de l'utilisateur
            $table->ipAddress('ip_address')->nullable(); // Adresse IP
            $table->string('user_agent')->nullable(); // Navigateur/Agent utilisateur
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index(['model_type', 'model_id']);
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modification_history');
    }
};

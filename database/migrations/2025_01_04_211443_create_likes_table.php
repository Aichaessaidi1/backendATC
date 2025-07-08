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
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Référence à l'utilisateur qui aime
            $table->foreignId('article_id')->constrained()->onDelete('cascade'); // Référence à l'article aimé
            $table->unique(['user_id', 'article_id']); // Un utilisateur ne peut liker un article qu'une seule fois
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            $table->dropForeign(['user_id']);  // Supprimer la contrainte de clé étrangère
            $table->dropForeign(['article_id']); // Supprimer la contrainte de clé étrangère
        });


        Schema::dropIfExists('likes');
    }
};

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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Référence à l'utilisateur qui commente
            $table->foreignId('article_id')->constrained()->onDelete('cascade'); // Référence à l'article commenté
            $table->text('comment'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);  // Supprimer la contrainte de clé étrangère
            $table->dropForeign(['article_id']); // Supprimer la contrainte de clé étrangère
        });
        Schema::dropIfExists('comments');
    }
};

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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Référence à l'utilisateur qui reçoit la notification
            $table->string('message'); // Message de la notification
            $table->boolean('is_read')->default(false); // Si la notification a été lue
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) { 
            $table->dropForeign(['user_id']);  // Supprimer la contrainte de clé étrangère
        });
        Schema::dropIfExists('notifications');
    }
};


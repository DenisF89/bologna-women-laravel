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
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            $table->string('competition')->nullable();
            $table->dateTime('played_at');
            $table->string('location')->nullable();
            $table->boolean('is_home')->default(true);
            $table->string('phase')->nullable();
            $table->unsignedTinyInteger('team_score')->nullable();
            $table->unsignedTinyInteger('opponent_score')->nullable();
            $table->string('status')->default('scheduled');
            $table->text('notes')->nullable();

            //relazioni
            $table->foreignId('team_id')->constrained()->restrictOnDelete();
            $table->foreignId('opponent_id')->constrained()->restrictOnDelete();

            $table->timestamps();

            //controllo duplicati
            $table->unique(['team_id','opponent_id','played_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};

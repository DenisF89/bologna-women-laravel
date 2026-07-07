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
        Schema::create('players', function (Blueprint $table) {
            $table->id();

            //dati personali
            $table->string('first_name');
            $table->string('last_name');
            $table->date('birth_date');
            $table->string('nationality');
            $table->string('fiscal_code', 16)->unique();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('post_code', 20)->nullable();
            $table->string('phone', 30)->nullable();

            //giocatrice
            $table->string('photo')->nullable();
            $table->string('role')->nullable();
            $table->unsignedTinyInteger('shirt_number')->nullable();
            $table->text('career')->nullable();

            //relazioni
            $table->foreignId("team_id")->constrained()->restrictOnDelete();
            $table->foreignId("user_id")->nullable()->unique()->constrained()->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};

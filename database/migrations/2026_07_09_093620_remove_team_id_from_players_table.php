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
        Schema::table('players', function (Blueprint $table) {
            $table->dropForeign(["team_id"]);
            $table->dropColumn('team_id');
            $table->dropColumn(["photo"]);
            $table->dropColumn(["role"]);
            $table->dropColumn(["shirt_number"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->foreignId("team_id")->constrained()->restrictOnDelete();
            $table->string('photo')->nullable();
            $table->string('role')->nullable();
            $table->unsignedTinyInteger('shirt_number')->nullable();
        });
    }
};

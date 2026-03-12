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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->date('match_date');
            $table->time('match_time');
            $table->foreignId('phase_id')
                ->constrained('phases')
                ->cascadeOnDelete();
            $table->foreignId('home_team_id')
                ->constrained('teams')
                ->cascadeOnDelete();
            $table->foreignId('away_team_id')
                ->constrained('teams')
                ->cascadeOnDelete();
            $table->integer('home_goals')->default(0);
            $table->integer('away_goals')->default(0);
            $table->string('status')->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};

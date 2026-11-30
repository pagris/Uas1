<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_requirements', function (Blueprint $table) {
            $table->string('gpu', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('game_requirements', function (Blueprint $table) {
            $table->dropColumn('gpu');
        });
    }
};

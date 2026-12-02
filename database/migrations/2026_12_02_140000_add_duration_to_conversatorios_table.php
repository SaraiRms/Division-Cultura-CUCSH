<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversatorios', function (Blueprint $table) {
            // Cuánto dura el conversatorio (en minutos); con eso se sabe cuándo ya terminó
            $table->unsignedSmallInteger('duration_minutes')->default(120)->after('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('conversatorios', function (Blueprint $table) {
            $table->dropColumn('duration_minutes');
        });
    }
};

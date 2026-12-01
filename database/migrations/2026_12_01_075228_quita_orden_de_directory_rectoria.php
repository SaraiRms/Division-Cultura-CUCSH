<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('directory_rectoria', function (Blueprint $table) {
            $table->dropIndex(['orden']);
            $table->dropColumn('orden');
        });
    }

    public function down(): void
    {
        Schema::table('directory_rectoria', function (Blueprint $table) {
            $table->unsignedSmallInteger('orden')->default(0)->index();
        });
    }
};
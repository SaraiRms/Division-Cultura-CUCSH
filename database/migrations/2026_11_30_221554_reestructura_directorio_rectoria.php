<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('directory_rectoria', function (Blueprint $table) {
            $table->string('unidad', 150)->nullable()->after('id');
            $table->unsignedBigInteger('parent_id')->nullable()->after('unidad');
            $table->foreign('parent_id')->references('id')->on('directory_rectoria')->nullOnDelete();
            $table->unsignedSmallInteger('orden')->default(0)->index();
            $table->string('email', 190)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('phone_ext', 150)->nullable();
            $table->string('address', 255)->nullable();
        });

        // Lo que antes era "área" pasa a ser la dependencia (unidad)
        DB::table('directory_rectoria')->update([
            'unidad' => DB::raw("COALESCE(NULLIF(area, ''), NULLIF(cargo, ''), 'Rectoría')"),
        ]);

        Schema::table('directory_rectoria', function (Blueprint $table) {
            $table->dropColumn('area');
        });
    }

    public function down(): void
    {
        Schema::table('directory_rectoria', function (Blueprint $table) {
            $table->string('area', 150)->nullable();
        });

        DB::table('directory_rectoria')->update(['area' => DB::raw('unidad')]);

        Schema::table('directory_rectoria', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['unidad', 'parent_id', 'orden', 'email', 'phone', 'phone_ext', 'address']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    Schema::table('musics', function (Blueprint $table) {
        $table->string('file_path')->nullable(); // Untuk simpan file lagu
        $table->string('cover_path')->nullable(); // Untuk simpan foto album
        $table->string('duration')->nullable(); // Untuk durasi
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void {
    Schema::table('musics', function (Blueprint $table) {
        $table->dropColumn(['file_path', 'cover_path', 'duration']);
    });
}
};

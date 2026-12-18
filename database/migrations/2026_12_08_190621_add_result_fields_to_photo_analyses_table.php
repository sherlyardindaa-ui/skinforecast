<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photo_analyses', function (Blueprint $table) {
            $table->string('skin_type_label', 30)->nullable()->after('user_id');
            $table->string('source', 20)->nullable()->after('care_note');
        });
    }

    public function down(): void
    {
        Schema::table('photo_analyses', function (Blueprint $table) {
            $table->dropColumn(['skin_type_label', 'source']);
        });
    }
};
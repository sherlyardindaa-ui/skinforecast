<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->after('email');
            $table->date('birth_date')->nullable()->after('role');
            $table->string('google_id')->nullable()->unique()->after('birth_date');
            $table->string('avatar')->nullable()->after('google_id');
            $table->timestamp('privacy_consent_at')->nullable()->after('avatar');
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['role', 'birth_date', 'google_id', 'avatar', 'privacy_consent_at']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
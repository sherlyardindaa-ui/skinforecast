<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Profil kulit pengguna
        Schema::create('skin_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('skin_type', 20)->nullable();
            $table->json('concerns')->nullable();
            $table->string('city', 100)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('monthly_budget')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        // Ringkasan hasil analisis foto (foto tidak disimpan)
        Schema::create('photo_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('skin_type_note');
            $table->string('concern_title');
            $table->text('concern_note');
            $table->text('care_note');
            $table->timestamp('analyzed_at');
            $table->timestamps();
        });

        // Kategori produk
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->unsignedTinyInteger('step_order')->default(1);
            $table->boolean('use_morning')->default(true);
            $table->boolean('use_night')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Produk skincare rujukan
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('brand', 100);
            $table->unsignedInteger('price');
            $table->string('bpom_number', 50)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->json('skin_types')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['category_id', 'price']);
        });

        // Bahan aktif
        Schema::create('active_ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Aturan kombinasi dua bahan aktif (ingredient_a_id selalu lebih kecil dari ingredient_b_id)
        Schema::create('ingredient_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_a_id')->constrained('active_ingredients')->cascadeOnDelete();
            $table->foreignId('ingredient_b_id')->constrained('active_ingredients')->cascadeOnDelete();
            $table->string('status', 20); // aman, hati_hati, dipisah
            $table->text('reason');
            $table->text('usage_guide');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['ingredient_a_id', 'ingredient_b_id']);
        });

        // Jurnal kulit harian
        Schema::create('skin_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('entry_date');
            $table->unsignedTinyInteger('oil_score');
            $table->unsignedTinyInteger('dryness_score');
            $table->unsignedTinyInteger('redness_score');
            $table->unsignedTinyInteger('acne_score');
            $table->string('routine_used')->nullable();
            $table->text('notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'entry_date']);
        });

        // Pengaturan privasi pencatatan suhu dan siklus
        Schema::create('privacy_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('private_tracking_enabled')->default(false);
            $table->timestamp('enabled_at')->nullable();
            $table->timestamps();
        });

        // Catatan suhu tubuh
        Schema::create('body_temperature_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('temperature', 4, 1);
            $table->char('unit', 1)->default('C');
            $table->dateTime('measured_at');
            $table->timestamps();

            $table->index(['user_id', 'measured_at']);
        });

        // Catatan siklus menstruasi
        Schema::create('menstrual_cycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menstrual_cycles');
        Schema::dropIfExists('body_temperature_logs');
        Schema::dropIfExists('privacy_settings');
        Schema::dropIfExists('skin_journals');
        Schema::dropIfExists('ingredient_rules');
        Schema::dropIfExists('active_ingredients');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('photo_analyses');
        Schema::dropIfExists('skin_profiles');
    }
};
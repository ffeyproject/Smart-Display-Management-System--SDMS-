<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. users
        Schema::dropIfExists('users');
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('status')->default('active');
            $table->timestamp('last_login')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 3. device_groups
        Schema::create('device_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 4. media
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['image', 'video'])->default('image');
            $table->string('file_path');
            $table->string('thumbnail')->nullable();
            $table->integer('duration')->default(10);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 5. playlists
        Schema::create('playlists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('loop')->default(true);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 6. playlist_items
        Schema::create('playlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playlist_id')->constrained('playlists')->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->integer('sequence')->default(1);
            $table->integer('duration')->default(10);
            $table->timestamps();
        });

        // 7. layouts
        Schema::create('layouts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('json_layout')->nullable();
            $table->string('background')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 8. devices
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_group_id')->nullable()->constrained('device_groups')->nullOnDelete();
            $table->foreignId('layout_id')->nullable()->constrained('layouts')->nullOnDelete();
            $table->foreignId('playlist_id')->nullable()->constrained('playlists')->nullOnDelete();
            $table->string('device_name');
            $table->string('device_code')->unique();
            $table->string('ip_address')->nullable();
            $table->string('status')->default('offline');
            $table->timestamp('last_online')->nullable();
            $table->timestamps();
        });

        // 9. product_categories
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 10. products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->string('photo')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 11. product_images
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('image');
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        // 12. qr_codes
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type');
            $table->text('content');
            $table->string('image')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 13. running_texts
        Schema::create('running_texts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->integer('speed')->default(20);
            $table->integer('font_size')->default(24);
            $table->string('font_color')->default('#ffffff');
            $table->string('background_color')->default('#1e293b');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 14. schedules
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_group_id')->nullable()->constrained('device_groups')->nullOnDelete();
            $table->foreignId('playlist_id')->nullable()->constrained('playlists')->nullOnDelete();
            $table->foreignId('layout_id')->nullable()->constrained('layouts')->nullOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('repeat_day')->nullable();
            $table->integer('priority')->default(1);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 15. device_logs
        Schema::create('device_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->string('event');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 16. settings
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('device_logs');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('running_texts');
        Schema::dropIfExists('qr_codes');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('devices');
        Schema::dropIfExists('layouts');
        Schema::dropIfExists('playlist_items');
        Schema::dropIfExists('playlists');
        Schema::dropIfExists('media');
        Schema::dropIfExists('device_groups');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};

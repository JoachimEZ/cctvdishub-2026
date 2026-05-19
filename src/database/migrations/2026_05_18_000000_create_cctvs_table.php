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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('cameras', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location_name')->nullable();
            $table->text('address')->nullable();
            $table->string('region')->nullable(); // Jakarta Pusat, Barat, dll
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('rtsp_url')->nullable();
            $table->string('stream_path')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('status')->default('online');
            $table->integer('viewers_count')->default(0);
            $table->timestamps();
        });

        Schema::create('camera_category', function (Blueprint $table) {
            $table->foreignId('camera_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camera_category');
        Schema::dropIfExists('cameras');
        Schema::dropIfExists('categories');
    }
};

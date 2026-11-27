<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bike_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 32)->default('under_review'); // under_review | published | rejected
            $table->string('bike_name');
            $table->string('slug')->unique();
            $table->string('brand')->nullable();
            $table->string('category', 64); // scooter | sport | cruiser | dirt | bicycle
            $table->unsignedInteger('year')->nullable();
            $table->unsignedInteger('engine_cc')->nullable();
            $table->unsignedInteger('weight_kg')->nullable();
            $table->unsignedInteger('top_speed_kmh')->nullable();
            $table->decimal('horsepower', 8, 1)->nullable();
            $table->decimal('torque_nm', 8, 1)->nullable();
            $table->decimal('mileage_kmpl', 8, 1)->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('currency', 8)->default('USD');
            $table->decimal('rating', 3, 1);
            $table->json('category_ratings'); // power, handling, comfort, design, value
            $table->string('title');
            $table->text('body');
            $table->json('pros');
            $table->json('cons');
            $table->string('ownership', 64)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('photo_name')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('category');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bike_reviews');
    }
};

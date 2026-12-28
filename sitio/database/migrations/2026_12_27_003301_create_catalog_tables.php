<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('title')->nullable();
            $table->text('description');
            $table->string('image');
            $table->string('whatsapp_message')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('ref')->unique();
            $table->string('serie');
            $table->string('slug')->unique();
            $table->string('modelo');
            $table->string('freno');
            $table->string('freno_key')->default('');
            $table->unsignedInteger('diameter');
            $table->unsignedInteger('load_kg');
            $table->unsignedInteger('height');
            $table->string('fixing');
            $table->string('fixing_detail');
            $table->boolean('conductive')->default(false);
            $table->string('material');
            $table->string('hardness');
            $table->unsignedInteger('width')->nullable();
            $table->string('housing');
            $table->string('gtin')->nullable();
            $table->text('description');
            $table->json('photos')->nullable();
            $table->json('specs')->nullable();
            $table->json('features')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('application_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unique(['application_id', 'product_id']);
        });

        Schema::create('advisors', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('area');
            $table->string('help');
            $table->string('phone');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('advisors');
        Schema::dropIfExists('application_product');
        Schema::dropIfExists('products');
        Schema::dropIfExists('applications');
    }
};

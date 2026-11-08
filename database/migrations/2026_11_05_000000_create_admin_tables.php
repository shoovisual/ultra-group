<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable();
            $table->string('category');
            $table->string('label');
            $table->unsignedInteger('price')->default(0);
            $table->string('image')->nullable();
            $table->string('blurb')->nullable();
            $table->text('summary')->nullable();
            $table->json('details')->nullable();
            $table->json('varieties')->nullable();
            $table->unsignedInteger('ratings')->default(0);
            $table->unsignedInteger('reviews')->default(0);
            $table->unsignedTinyInteger('recommend')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('solutions', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('number', 4);
            $table->string('title');
            $table->string('eyebrow');
            $table->string('heading');
            $table->text('body')->nullable();
            $table->string('card_body')->nullable();
            $table->json('card_tags')->nullable();
            $table->string('card_cta')->nullable();
            $table->json('items')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable()->unique();
            $table->string('source', 20)->default('website');
            $table->string('status', 20)->default('new');
            $table->string('name');
            $table->string('organization')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->json('interests')->nullable();
            $table->string('quantity_note')->nullable();
            $table->string('location')->nullable();
            $table->text('message')->nullable();
            $table->text('admin_notes')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamp('quoted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('variety')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('unit_price')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('quote_requests');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('solutions');
        Schema::dropIfExists('products');
    }
};

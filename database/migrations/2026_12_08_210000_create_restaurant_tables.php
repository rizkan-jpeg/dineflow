<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('description', 300);
            $table->unsignedInteger('price');
            $table->string('photo')->nullable();
            $table->string('tags')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_signature')->default(false);
            $table->timestamps();
        });

        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('area');
            $table->unsignedTinyInteger('capacity');
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dining_table_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('time', 5);
            $table->unsignedTinyInteger('party_size');
            $table->string('note')->nullable();
            $table->string('status')->default('confirmed');
            $table->timestamps();
            $table->index(['date', 'time']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('pickup_time', 5)->nullable();
            $table->string('note')->nullable();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('service');
            $table->unsignedInteger('total');
            $table->string('payment_method');
            $table->string('status')->default('received');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('price');
            $table->unsignedTinyInteger('qty');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('dining_tables');
        Schema::dropIfExists('menu_items');
    }
};

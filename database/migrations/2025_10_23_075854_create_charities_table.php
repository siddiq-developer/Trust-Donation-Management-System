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
    Schema::create('charities', function (Blueprint $table) {
    $table->id('charity_id');
    $table->enum('type', ['cash_assist', 'food_distribution', 'goods', 'other']);
    $table->text('description')->nullable();
    $table->dateTime('date_distributed');
    $table->decimal('amount',10,2)->nullable();
    $table->decimal('quantity',10,2)->nullable();

    $table->unsignedBigInteger('receiver_id')->nullable();
    $table->unsignedBigInteger('created_by')->nullable();

    $table->foreign('receiver_id')->references('id')->on('receivers')->onDelete('set null');
    $table->foreign('created_by')->references('id')->on('admins')->onDelete('set null');
    
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charities');
    }
};

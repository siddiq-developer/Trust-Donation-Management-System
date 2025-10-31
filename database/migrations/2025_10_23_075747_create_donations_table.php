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
      Schema::create('donations', function (Blueprint $table) {
    $table->id('donation_id');
    $table->enum('type', ['cash', 'goods', 'food', 'other']);
    $table->text('description')->nullable();
    $table->dateTime('date_received');
    $table->decimal('amount', 10,2)->nullable();
    $table->decimal('quantity', 10,2)->nullable();
    $table->unsignedBigInteger('donor_id')->nullable();
    $table->json('attachments')->nullable();
    $table->unsignedBigInteger('created_by')->nullable();

    $table->foreign('donor_id')->references('donor_id')->on('donors')->onDelete('set null');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};

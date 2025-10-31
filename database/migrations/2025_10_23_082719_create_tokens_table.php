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
    Schema::create('tokens', function (Blueprint $table) {


    $table->id();
    $table->string('token_number')->unique(); // sequential number
    $table->string('event_type'); // charity/donation event type
    $table->string('event_name')->nullable(); // e.g. Ramadan Food Drive
    $table->enum('donation_type', ['cash', 'goods', 'food', 'other']); // type of donation
    $table->text('description')->nullable(); // optional details
    $table->dateTime('event_date');
    $table->string('receiver_name')->nullable(); // ✅ added line
    $table->unsignedBigInteger('assigned_to_receiver_id')->nullable();
    $table->enum('status', ['generated','assigned','used'])->default('generated');
    $table->boolean('printed')->default(false);
    $table->unsignedBigInteger('created_by')->nullable();

    $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
    $table->foreign('assigned_to_receiver_id')->references('receiver_id')->on('receivers')->onDelete('set null');

    $table->timestamps();

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tokens');
    }
};

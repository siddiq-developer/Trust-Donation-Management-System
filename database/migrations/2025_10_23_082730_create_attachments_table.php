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
       Schema::create('attachments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('attachable_id'); // polymorphic ID
    $table->string('attachable_type'); // donation, charity, token etc.
    $table->string('path'); // file path
    $table->string('type')->nullable(); // file type (image/pdf)
    $table->unsignedBigInteger('uploaded_by')->nullable(); // admin ID
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};

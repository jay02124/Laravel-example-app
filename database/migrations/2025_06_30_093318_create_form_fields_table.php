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
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->string('field_type'); // Header, Paragraph, File Upload, Text, Email, Phone
            $table->string('field_name')->nullable(); // Name attribute
            $table->string('class')->nullable(); // CSS class
            $table->string('placeholder')->nullable(); // Placeholder text
            $table->string('image_type')->nullable(); // Image type (e.g., jpg, png)
            $table->string('default_image_url')->nullable(); // Default image URL
            $table->string('value')->nullable(); // Input value
            $table->text('field_attributes')->nullable(); // JSON for additional attributes
            $table->integer('order')->default(0); // For sorting fields
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};

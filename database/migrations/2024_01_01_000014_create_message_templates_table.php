<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category'); // MARKETING, UTILITY, AUTHENTICATION
            $table->string('language')->default('en_US');
            $table->text('body');
            $table->enum('meta_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('twilio_sid')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_templates');
    }
};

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
        Schema::create('calendar_entry_clothing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendar_entry_id')->constrained('calendar_entries')->onDelete('cascade');
            $table->foreignId('clothing_id')->constrained('clothing')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_entry_clothing');
    }
};

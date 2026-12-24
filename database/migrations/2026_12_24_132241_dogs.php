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
        Schema::create('Dogs', function (Blueprint $table){
            $table->id();
            $table->foreignId('Pet_ID')->constrained('Pets');
            $table->string('Training_Level', 100);
            $table->string('Excercise_Needs', 100);
            $table->boolean('Good_With_Children');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::DropIfExists('Dogs');
    }
};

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
        Schema::create('Cats', function (Blueprint $table){
            $table->id();
            $table->foreignId('Pet_ID')->constrained('Pets');
            $table->boolean('Indoor_Only');
            $table->boolean('Litter_Trained');
            $table->string('Temperament', 100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::DropIfExists('Cats');
    }
};
